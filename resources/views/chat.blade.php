
<!DOCTYPE html>
<html>
<head>
    <title>AI Chatbot</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        .chat-box { width: 400px; margin: 50px auto; background: #fff; padding: 15px; }
        .messages { height: 300px; overflow-y: auto; border: 1px solid #ccc; padding: 10px; }
        .user { color: blue; margin: 5px 0; }
        .bot { color: green; margin: 5px 0; }
        input { width: 80%; padding: 8px; }
        button { padding: 8px; }
    </style>
</head>
<body>

<div class="chat-box">
    <h3>AI Chatbot</h3>
    <div class="messages" id="chat"></div>
    <input type="text" id="message" placeholder="Type message..." />
    <button onclick="sendMessage()">Send</button>
</div>

<script>
function sendMessage() {
    let msg = document.getElementById('message').value;
    let chat = document.getElementById('chat');

    chat.innerHTML += `<div class="user">You: ${msg}</div>`;
    document.getElementById('message').value = '';

    fetch('/chat', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ message: msg })
    })
    .then(res => res.json())
    .then(data => {
        chat.innerHTML += `<div class="bot">Bot: ${data.reply}</div>`;
        chat.scrollTop = chat.scrollHeight;
    });
}
</script>

</body>
</html>