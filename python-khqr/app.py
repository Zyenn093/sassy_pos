from flask import Flask, request, jsonify
from flask_cors import CORS
from bakong_khqr import KHQR
import pymysql, pymysql.cursors
import os, time, datetime, logging, requests
from dotenv import load_dotenv

# Load Laravel .env
load_dotenv(dotenv_path=os.path.join(os.path.dirname(__file__), '..', '.env'))

app = Flask(__name__)
CORS(app)

logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

# ── Config from .env ────────────────────────────────────────────────────────
BAKONG_TOKEN  = os.getenv('BAKONG_TOKEN', '')
MERCHANT_ID   = os.getenv('MERCHANT_BAKONG_ID', 'rithveasna@bkrt')
MERCHANT_NAME = os.getenv('MERCHANT_NAME', 'VEASNA OMG')
MERCHANT_CITY = os.getenv('MERCHANT_CITY', 'PHNOM PENH')

DB_HOST = os.getenv('DB_HOST', '127.0.0.1')
DB_PORT = int(os.getenv('DB_PORT', 3306))
DB_NAME = os.getenv('DB_DATABASE', '')
DB_USER = os.getenv('DB_USERNAME', 'root')
DB_PASS = os.getenv('DB_PASSWORD', '')

TELEGRAM_BOT_TOKEN = os.getenv('TELEGRAM_BOT_TOKEN')
TELEGRAM_CHAT_ID   = os.getenv('TELEGRAM_CHAT_ID', '')

# ── Init bakong-khqr ────────────────────────────────────────────────────────
try:
    khqr = KHQR(BAKONG_TOKEN)
    logger.info(f"✅ KHQR initialized — merchant: {MERCHANT_ID}")
except Exception as e:
    logger.error("KHQR initialization failed (%s).", type(e).__name__)
    khqr = None


# ── DB ──────────────────────────────────────────────────────────────────────
def get_db():
    return pymysql.connect(
        host=DB_HOST, port=DB_PORT,
        user=DB_USER, password=DB_PASS,
        database=DB_NAME,
        cursorclass=pymysql.cursors.DictCursor,
        autocommit=True
    )


# ── Telegram ─────────────────────────────────────────────────────────────────
def send_telegram(amount, currency, bill_number):
    if not TELEGRAM_BOT_TOKEN:
        logger.warning("Telegram notifications are disabled: TELEGRAM_BOT_TOKEN is not configured.")
        return
    if not TELEGRAM_CHAT_ID:
        logger.warning("⚠️  TELEGRAM_CHAT_ID not set — skipping notification")
        return
    try:
        symbol = '$' if currency == 'USD' else '៛'
        amt    = f"{float(amount):.2f}" if currency == 'USD' else f"{int(float(amount)):,}"
        msg = (
            f"✅ *Payment Received!*\n\n"
            f"💰 Amount: *{symbol}{amt} {currency}*\n"
            f"🧾 Bill: `{bill_number}`\n"
            f"🏪 Merchant: {MERCHANT_NAME}\n"
            f"🕐 Time: {datetime.datetime.now().strftime('%Y-%m-%d %H:%M:%S')}"
        )
        requests.post(
            f"https://api.telegram.org/bot{TELEGRAM_BOT_TOKEN}/sendMessage",
            json={'chat_id': TELEGRAM_CHAT_ID, 'text': msg, 'parse_mode': 'Markdown'},
            timeout=8
        )
        logger.info(f"✅ Telegram notification sent for {bill_number}")
    except Exception as e:
        logger.error("Telegram request failed (%s).", type(e).__name__)


# ── Routes ──────────────────────────────────────────────────────────────────

@app.route('/generate', methods=['POST'])
def generate():
    """Generate KHQR — called by Laravel POS and cart"""
    body = request.get_json(force=True) or {}

    # Support POS (pos_amount) and cart (amount) flows
    if body.get('pos_amount'):
        total = float(body['pos_amount'])
        bill  = body.get('pos_ref') or f"POS-{int(time.time())}"
    else:
        total = float(body.get('amount', 0))
        bill  = body.get('bill_number') or f"ORD-{int(time.time())}"

    if total <= 0:
        return jsonify({'success': False, 'message': 'Invalid amount'}), 422

    currency = body.get('currency', 'USD').upper()

    if not khqr:
        return jsonify({'success': False, 'message': 'KHQR not initialized'}), 500

    try:
        # Generate QR string using bakong-khqr package
        qr_string = khqr.create_qr(
            bank_account  = MERCHANT_ID,
            merchant_name = MERCHANT_NAME,
            merchant_city = MERCHANT_CITY,
            amount        = total,
            currency      = currency,
            store_label   = 'Sassy Latte',
            bill_number   = bill,
            terminal_label= 'POS1',
            static        = False
        )

        # MD5 for payment polling
        md5 = khqr.generate_md5(qr_string)

        # QR image as base64 PNG
        qr_image = khqr.qr_image(qr_string, format='base64')

        logger.info(f"✅ QR generated: bill={bill} amount={total} {currency}")

    except Exception as e:
        logger.error("QR generation failed (%s).", type(e).__name__)
        return jsonify({'success': False, 'message': 'QR generation failed'}), 500

    # Save to DB
    expires = datetime.datetime.now() + datetime.timedelta(minutes=30)
    try:
        conn = get_db()
        with conn.cursor() as cur:
            cur.execute(
                "INSERT INTO payments "
                "(md5, qr_code, amount, currency, bill_number, status, expires_at, created_at, updated_at) "
                "VALUES (%s, %s, %s, %s, %s, 'PENDING', %s, NOW(), NOW())",
                (md5, qr_string, total, currency, bill, expires)
            )
            payment_id = cur.lastrowid
        conn.close()
    except Exception as e:
        logger.error("Payment database operation failed (%s).", type(e).__name__)
        return jsonify({'success': False, 'message': 'Payment could not be saved'}), 503

    return jsonify({
        'success'     : True,
        'qr'          : qr_string,
        'qr_svg'      : qr_image,   # base64 PNG from bakong-khqr
        'md5'         : md5,
        'payment_id'  : payment_id,
        'amount'      : f"{total:.2f}",
        'order_number': bill,
        'expires_at'  : expires.isoformat(),
    })


@app.route('/check-by-id', methods=['POST'])
def check_by_id():
    """Poll payment status by payment_id — called by Laravel POS"""
    body = request.get_json(force=True) or {}
    pid  = body.get('payment_id')

    if not pid:
        return jsonify({'success': False, 'message': 'payment_id required'}), 422

    try:
        conn = get_db()
        with conn.cursor() as cur:
            cur.execute("SELECT * FROM payments WHERE id = %s", (pid,))
            p = cur.fetchone()
        conn.close()
    except Exception as e:
        logger.error("Payment status lookup failed (%s).", type(e).__name__)
        return jsonify({'success': False, 'message': 'Payment status unavailable'}), 503

    if not p:
        return jsonify({'success': False, 'message': 'Not found'}), 404

    if p['status'] == 'SUCCESS':
        return jsonify({'success': True, 'paid': True})

    if p['expires_at'] < datetime.datetime.now():
        _set_status(pid, 'EXPIRED')
        return jsonify({'success': False, 'paid': False, 'expired': True})

    # Check with Bakong
    try:
        status = khqr.check_payment(p['md5'])
        is_paid = (status == 'PAID')
    except Exception as e:
        logger.error("Payment check failed (%s).", type(e).__name__)
        is_paid = False

    _bump(pid)

    if is_paid:
        _set_status(pid, 'SUCCESS')
        send_telegram(p['amount'], p['currency'], p['bill_number'])
        return jsonify({'success': True, 'paid': True})

    return jsonify({'success': True, 'paid': False})


@app.route('/status', methods=['GET'])
def status():
    """Health check"""
    return jsonify({
        'status'     : 'ok',
        'merchant_id': MERCHANT_ID,
        'initialized': khqr is not None,
    })


# ── DB helpers ──────────────────────────────────────────────────────────────
def _set_status(pid, status):
    try:
        conn = get_db()
        with conn.cursor() as cur:
            cur.execute(
                "UPDATE payments SET status=%s, "
                "paid_at=IF(%s='SUCCESS',NOW(),NULL), updated_at=NOW() WHERE id=%s",
                (status, status, pid)
            )
        conn.close()
    except Exception:
        pass


def _bump(pid):
    try:
        conn = get_db()
        with conn.cursor() as cur:
            cur.execute(
                "UPDATE payments SET check_attempts=check_attempts+1, "
                "last_checked_at=NOW(), updated_at=NOW() WHERE id=%s", (pid,)
            )
        conn.close()
    except Exception:
        pass


if __name__ == '__main__':
    port = int(os.getenv('PORT', 5000))
    print(f"🚀 KHQR Service starting on port {port}")
    print(f"💳 Merchant ID : {MERCHANT_ID}")
    print(f"🏪 Merchant    : {MERCHANT_NAME}")
    print(f"🏙️  City        : {MERCHANT_CITY}")
    app.run(host='0.0.0.0', port=port, debug=False)
