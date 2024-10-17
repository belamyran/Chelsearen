from flask import Flask, render_template

app = Flask(__name__)


@app.route("/")
def home():
    return render_template("couleur.html")

@app.route("/traitement")
def traitement():
    return "traitement de donnees"

if __name__ == "__main__":
    app.run(debug=True)