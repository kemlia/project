<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detail Artikel</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background-color: #0d1117;
      color: #c9d1d9;
    }

    header {
      background-color: #161b22;
      padding: 1em 2em;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 2px solid #238636;
    }

    header h1 {
      color: #58a6ff;
      margin: 0;
      font-size: 1.5em;
    }

    nav a {
      color: #8b949e;
      margin-left: 20px;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    nav a:hover {
      color: #58a6ff;
    }

    .container {
      max-width: 800px;
      margin: 40px auto;
      background-color: #161b22;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 15px rgba(88, 166, 255, 0.1);
    }

    .post-title {
      font-size: 2em;
      color: #58a6ff;
      margin-bottom: 10px;
    }

    .post-meta {
      font-size: 0.9em;
      color: #8b949e;
      margin-bottom: 20px;
    }

    .post-image {
      width: 100%;
      border-radius: 5px;
      margin-bottom: 25px;
      border: 2px solid #30363d;
    }

    .post-content p {
      line-height: 1.8;
      margin-bottom: 15px;
    }

    .post-content h3 {
      color: #79c0ff;
      margin-top: 30px;
    }

    footer {
      background-color: #161b22;
      color: #8b949e;
      text-align: center;
      padding: 20px;
      margin-top: 60px;
      border-top: 1px solid #30363d;
    }

    @media (max-width: 768px) {
      .container {
        margin: 20px;
        padding: 20px;
      }
    }

    .comments {
      margin-top: 50px;
      border-top: 1px solid #30363d;
      padding-top: 30px;
    }

    .comments h3 {
      color: #58a6ff;
      margin-bottom: 20px;
    }

    .comment {
      background: #0d1117;
      border: 1px solid #30363d;
      padding: 15px;
      border-radius: 5px;
      margin-bottom: 20px;
    }

    .comment .name {
      color: #79c0ff;
      font-weight: bold;
    }

    .comment-form textarea,
    .comment-form input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 4px;
      border: 1px solid #30363d;
      background: #0d1117;
      color: #c9d1d9;
    }

    .comment-form button {
      padding: 10px 20px;
      background: #238636;
      border: none;
      border-radius: 4px;
      color: white;
      cursor: pointer;
    }

    .comment-form button:hover {
      background: #2ea043;
    }
  </style>
</head>
<body>

<header>
  <h1>Tribun SB</h1>
  <nav>
    <a href="{{ route('user_index') }}">Beranda</a>
    <a href="/artikel">Artikel</a>
  </nav>
</header>

<div class="container">
  <h2 class="post-title">{{ $user->title }}</h2>
  <p class="post-meta">Dipublikasikan pada 15 Mei 2025 oleh <strong>Admin</strong></p>
  <img src="{{ $user->gambar }}" alt="Gambar Artikel" class="post-image">
  <div class="post-content">
    <div class="post-content">
    {{ $user->content }}
  </div>
  </div>

  <div class="comments">
    <h3>💬 Komentar</h3>

    @foreach($data as $kaori)
      <div class="comment">
        <p class="name">{{ $kaori->name }}</p>
        <p>{{ $kaori->comment }}</p>
      </div>
    @endforeach

    <div class="comment-form">
      <h3>Tinggalkan Komentar</h3>
     <form action="{{ route('post_komen') }}" method="POST">
    @csrf
    <input type="hidden" name="post_id" value="{{ $user->id }}">  
    <input type="text" name="name" placeholder="Nama Anda" required>
    <textarea name="comment" rows="4" placeholder="Tulis komentar Anda..." required></textarea>
    <button type="submit">Kirim Komentar</button>
</form>

    </div>
  </div>
</div>

<footer>
  &copy; 2025 MyBlog. Dibuat dengan 💙 dan Laravel.
</footer>

</body>
</html>

