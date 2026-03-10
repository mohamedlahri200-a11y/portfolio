    </main>
    <footer>
        <div class="footer-container">
            <p class="footer-logo">MOHAMED LAHRI<span class="dot"></span></p>
            <div class="footer-links">
                <a href="https://github.com/mohamedlahri200-a11y" target="_blank">GitHub</a>
                <a href="https://www.linkedin.com/in/mohamed-lahri-52067a322" target="_blank">LinkedIn</a>
                <a href="mailto:mohamed.lahri200@gmail.com">Email</a>
            </div>
        </div>
    </footer>

    <!-- Chatbot -->
    <div id="chatbot-btn" onclick="toggleChat()">🤖</div>
    <div id="chatbot-window" class="chat-hidden">
        <div class="chat-header">
            <span>🤖 Assistant de Mohamed</span>
            <button onclick="toggleChat()">✕</button>
        </div>
        <div class="chat-messages" id="chatMessages">
            <div class="msg bot">Salut ! 👋 Posez-moi une question sur Mohamed.</div>
        </div>
        <form class="chat-input" onsubmit="sendChat(event)">
            <input type="text" id="chatInput" placeholder="Votre question..." autocomplete="off">
            <button type="submit">➤</button>
        </form>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
