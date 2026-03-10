from flask import Flask, request, jsonify
from flask_cors import CORS

app = Flask(__name__)
CORS(app)

# --- DONNÉES DE MOHAMED (INCHANGÉES) ---
PROFILE = {
    "nom": "Mohamed Lahri",
    "localisation": "Oujda, Maroc",
    "email": "mohamed.lahri200@gmail.com",
    "linkedin": "https://www.linkedin.com/in/mohamed-lahri-52067a322",
    "github": "https://github.com/mohamedlahri200-a11y",
    "formation": [
        "2025-2028 : Cycle Ingénieur Génie Informatique, ENSA Oujda (Génie Logiciel & IA)",
        "2023-2025 : Cycle Préparatoire, ENSA Oujda (Mention Bien)",
        "2022-2023 : Bac Sciences Mathématiques A, Oujda (Mention Bien)"
    ],
    "certifications": [
        "Prompt Engineering for Developers (DeepLearning.AI / OpenAI)",
        "Machine Learning Fundamentals (Coursera)",
        "Git & GitHub (Atlassian / Coursera)",
        "Java Programming (Duke University)"
    ],
    "competences": ["Python", "Java", "C", "JavaScript", "HTML/CSS", "SQL", "React", "Git", "Flask", "Machine Learning", "NLP"],
    "projets": ["APOGEE (Java, MySQL)", "IA Reports (Python, NLP)", "Snake Game (Python)", "TaskFlow (JS)", "E-commerce (PHP)", "Crypto Dashboard (React)"],
    "bio": "Étudiant passionné en Génie Informatique à l'ENSA d'Oujda, spécialisé en IA et Génie Logiciel."
}

KEYWORDS = {
    "nom": ["nom", "appel", "qui", "name", "présent"],
    "formation": ["formation", "étude", "école", "ensa", "bac", "diplôme", "parcours", "université"],
    "competences": ["compétence", "skill", "langage", "outil", "technologie", "maîtrise", "sait faire"],
    "projets": ["projet", "réalisation", "développé", "créé", "application", "portfolio"],
    "certifications": ["certification", "certificat", "cours", "formation en ligne", "mooc"],
    "contact": ["contact", "email", "mail", "joindre", "linkedin", "github", "réseaux"],
    "localisation": ["où", "ville", "pays", "localisation", "habite", "situe", "adresse"]
}

# --- LOGIQUE DU CHATBOT ---

def find_intent(message: str) -> str:
    msg = message.lower()
    for intent, keywords in KEYWORDS.items():
        if any(kw in msg for kw in keywords):
            return intent
    return "unknown"

def build_response(intent: str) -> str:
    p = PROFILE
    responses = {
        "nom": f"Je suis {p['nom']}, {p['bio']}",
        "formation": "🎓 **Formation :**\n" + "\n".join(f"• {f}" for f in p["formation"]),
        "competences": "💻 **Compétences :**\n" + ", ".join(p["competences"]),
        "projets": "🚀 **Projets :**\n" + "\n".join(f"• {pr}" for pr in p["projets"]),
        "certifications": "🏅 **Certifications :**\n" + "\n".join(f"• {c}" for c in p["certifications"]),
        "contact": f"📬 **Contact :**\n• Email : {p['email']}\n• LinkedIn : {p['linkedin']}\n• GitHub : {p['github']}",
        "localisation": f"📍 {p['nom']} est basé à {p['localisation']}.",
        "unknown": "Je suis l'assistant de Mohamed Lahri. Vous pouvez me poser des questions sur son parcours, ses compétences, ses projets ou ses coordonnées ! 😊"
    }
    return responses.get(intent, responses["unknown"])

# --- ROUTES FLASK ---

@app.route("/", methods=["GET"])
def home():
    return "Serveur du Chatbot de Mohamed Lahri actif !"

@app.route("/api/chat", methods=["POST"])
def chat():
    data = request.get_json()
    if not data:
        return jsonify({"reply": "Données JSON manquantes."}), 400
        
    message = data.get("message", "").strip()
    if not message:
        return jsonify({"reply": "Veuillez écrire un message."}), 400

    intent = find_intent(message)
    reply = build_response(intent)
    return jsonify({"reply": reply})

if __name__ == "__main__":
    # debug=True permet de voir les erreurs en temps réel
    app.run(debug=True, port=5000)
