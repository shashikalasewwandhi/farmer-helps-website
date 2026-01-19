<?php session_start(); ?>
<?php if (!isset($_SESSION['user'])) { header('Location: login.html'); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Farmer Group Chat</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Roboto', sans-serif;
      background: linear-gradient(to right, #e8f5e9, rgb(199, 247, 203));
      margin: 0;
      padding: 0;
    }

    .chat-header {
      position: relative;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: rgb(241, 241, 241);
      color: black;
      padding: 20px 40px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .chat-header .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .chat-header .logo img {
       height: 50px;
  margin-right: 10px;
    }

    .chat-title {
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      font-size: 24px;
      font-weight: bold;
      white-space: nowrap;
    }

    .chat-header a.back-link {
      display: flex;
      align-items: center;
      gap: 6px;
      color:rgb(7, 7, 7);
      font-size: 20px;
      font-weight: bold;
      text-decoration: none;
      font-weight: 500;
      background:rgb(15, 241, 53);
      padding: 10px 20px;
      border-radius: 5px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      transition: all 0.3s ease;

    }

    .chat-header a.back-link:hover {
      background: #c8e6c9;
      color: #1b5e20;
    }

    .chat-container {
      max-width: 700px;
      margin: 30px auto;
      background: white;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
    }

    .messages {
      height: 400px;
      overflow-y: scroll;
      border: 1px solid #ccc;
      padding: 15px;
      margin-bottom: 20px;
      border-radius: 10px;
      background: #f9f9f9;
    }

    .message {
      margin-bottom: 15px;
      background: #e8f5e9;
      padding: 10px 15px;
      border-radius: 10px;
      position: relative;
    }

    .message strong {
      color: #1b5e20;
    }

    .message img {
      max-width: 120px;
      display: block;
      margin-top: 8px;
      border-radius: 8px;
    }

    .send-form {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .send-form input[type="text"] {
      flex: 1;
      padding: 12px;
      border-radius: 10px;
      border: 1px solid #ccc;
      font-size: 15px;
    }

    .send-form button {
      background: #43a047;
      border: none;
      border-radius: 50%;
      width: 44px;
      height: 44px;
      color: white;
      font-size: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .send-form button:hover {
      background: #2e7d32;
    }

    .upload-icon {
      width: 44px;
      height: 44px;
      background: #66bb6a;
      color: white;
      font-size: 26px;
      border-radius: 50%;
      text-align: center;
      line-height: 44px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .upload-icon:hover {
      background: #43a047;
    }
    .my-message {
  text-align: right;
  background: #c8e6c9;
}

.my-message img {
  display: inline-block;
  max-width: 120px;
  border-radius: 8px;
  margin-top: 8px;
}

.other-message {
  text-align: left;
  background: #e0f2f1;
}

.other-message img {
  display: inline-block;
  max-width: 120px;
  border-radius: 8px;
  margin-top: 8px;
}

  </style>
</head>
<body>

  <div class="chat-header">
    <div class="logo">
      <img src="logo.png" alt="Logo">
    </div>
    <div class="chat-title">Farmer Group Chat</div>
    <a class="back-link" href="farmerDashboard.php">← Back</a>
  </div>

  <div class="chat-container">
    <div class="messages" id="messages"></div>

    <form class="send-form" id="sendForm" enctype="multipart/form-data">
      <input type="file" id="imageInput" name="image" style="display: none;">
      <label for="imageInput" class="upload-icon">+</label>
      <input type="text" name="message" placeholder="Type your message..." required>
      <button type="submit">&#x27A4;</button> <!-- Unicode send icon -->
    </form>
  </div>

  <script>
    function loadMessages() {
      fetch('load_messages.php')
        .then(res => res.text())
        .then(html => {
          const msgBox = document.getElementById('messages');
          msgBox.innerHTML = html;
          msgBox.scrollTop = msgBox.scrollHeight;
        });
    }

    document.getElementById('sendForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      fetch('send_message.php', {
        method: 'POST',
        body: formData
      }).then(() => {
        this.reset();
        loadMessages();
      });
    });

    setInterval(loadMessages, 3000);
    loadMessages();
  </script>
</body>
</html>
