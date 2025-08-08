<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Simple Project | Home</title>
    <style>
        body {
            margin: 0;
            background: #D9D9D9;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: rgba(69, 69, 69, 0.755);
            padding: 10px 20px;
            height: 60px;
        }

        .name {
            color: #fff;
            font-size: 20px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            gap: 15px;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            font-size: 16px;
        }

        .nav-button {
            background-color: white;
            color: black;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .nav-button:hover {
            background-color: rgba(236, 226, 226, 0.797);
        }

        a {
            text-decoration: none;
            color: white;
        }

        .create-post {
            border: none;
            height: 40px;
            width: 120px;
        }

        .create-post a {
            color: black;
        }

        .home {
            padding: 20px;
        }

        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .create-post {
            border: none;
            height: 40px;
            width: 120px;
            background-color: #f0f0f0;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
        }

        .create-post a {
            color: black;
        }

        .post-container {
            background-color: rgba(69, 69, 69, 0.422);
            padding: 10px 25px;
            margin: 10px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .post-content {
            max-width: 75%;
        }

        .post-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-items: flex-end;
            justify-content: center; 
            height: 100%;
        }

        .post-actions a, .post-actions button {
            background-color: white;
            color: black;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            text-align: center;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
        }

        .post-actions button:hover {
            background-color: rgba(236, 226, 226, 0.797);
        }

        .post-actions a:hover {
            background-color: rgba(236, 226, 226, 0.797);
        }

        h3 {
            font-size: 20px;
            margin: 10px 0px 0px 0px;
        }

        span {
            font-size: 14px;
            font-weight: 100;   
        }

        .date {
            font-size: 12px;
            margin: 5px 0px 0px 0px;
        }

        .body {
            margin: 20px 0px 10px 15px;
        }

        form {
            margin: 0;
        }
    </style>
</head>
<body>
    @auth 
    <nav>
        <div class="name">Hi, {{ auth()->user()->name }}!</div>

        <form action="/logout" method="POST">
            @csrf
            <button class="nav-button">Logout</button>
        </form>
    </nav>
    <div class="home">
        <div class="header-row">
            <h2>My Blog Post</h2>
            <button class="create-post"><a href="/create-post">Create Post</a></button>
        </div>

        @foreach($posts as $post)
        <div class="post-container">
            <div class="post-content">
                <h3>{{$post['title']}} <span>by {{$post->user->name}}</span></h3>
                <p class="date">{{\Carbon\Carbon::parse($post['created_at'])->format('F j, Y | g:i A')}}</p>
                <p class="body">{{$post['body']}}</p>
            </div>
            <div class="post-actions">
                <a href="/edit-post/{{$post->id}}">Edit</a>
                <form action="/delete-post/{{$post->id}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button>Delete</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    @else 
    <nav>
        <div class="name"></div>

        <button class="nav-button"><a href="/login" style="color: black;">Login</a></button>
    </nav>
    
    <div class="home">
        <h2>All Blog Post</h2>
        @foreach($posts as $post)
            <div class="post-container">
            <div class="post-content">
                <h3>{{$post['title']}} <span>by {{$post->user->name}}</span></h3>
                <p class="date">{{\Carbon\Carbon::parse($post['created_at'])->format('F j, Y | g:i A')}}</p>
                <p class="body">{{$post['body']}}</p>
            </div>
        </div>
        @endforeach
    </div>

    @endauth
</body>
</html>