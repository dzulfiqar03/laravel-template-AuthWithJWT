from flask import Flask, request, jsonify
import traceback

from scraping.penarikan_IGracias import penarikan_igracias
from scraping.penarikan_LHKPN import penarikan_lhkpn
from scraping.penarikan_minerba import penarikan_minerba

from flask_cors import CORS
app = Flask(__name__)
CORS(app)

@app.route("/run-script", methods=["POST"])
def run_script():
    try:
        pilihan = request.form.get('pilihan')
        nama_depan = request.form.get('first-name', '').strip()
        nama_belakang = request.form.get('last-name', '').strip()

        if not nama_depan or not nama_belakang:
            return jsonify({
                'status': 'error',
                'message': 'First Name dan Last Name tidak boleh kosong'
            }), 400

        if pilihan == "Igracias":
            hasil = penarikan_igracias()
        elif pilihan == "LHKPN":
            hasil = penarikan_lhkpn()
        elif pilihan == "Minerba":
            hasil = penarikan_minerba()
        else:
            return jsonify({
                'status': 'error',
                'message': 'Pilihan scraping tidak valid!'
            }), 400

        return jsonify({
            'status': 'ok',
            'data': hasil,
            'nama': f"{nama_depan} {nama_belakang}"
        })

    except Exception:
        return jsonify({
            'status': 'error',
            'message': 'Terjadi error saat scraping',
            'trace': traceback.format_exc()
        }), 500

if __name__ == "__main__":
    app.run(host="0.0.0.0", port=5050)
