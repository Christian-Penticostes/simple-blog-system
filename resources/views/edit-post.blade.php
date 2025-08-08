<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Simple Project | Home</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #D9D9D9;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }

        .post {
            width: 400px; 
            height: auto; 
            padding: 30px;
            box-shadow: 0px 0px 20px 4px #333333;
            border-radius: 10px;
            background: #d9d9d9ae;
            box-sizing: border-box;
        }

        h1 {
            text-align: center;
            margin: 0 0 30px 0;
            font-size: 32px;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px; 
        }

        .input-error {
            color: red;
            font-size: 13px;
            position: absolute;
            top: 100%;
            left: 0;
        }

        input {
            width: 100%;
            height: 40px;
            border-radius: 10px;
            border: 1px solid black;
            padding-left: 15px;
            font-size: 16px;
            box-sizing: border-box;
        }

        input,
        textarea {
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }

        button {
            border: none;
            height: 35px;
            width: 150px;
            border-radius: 10px;
            background: white;
            cursor: pointer;
            font-size: 16px;
            margin: 10px 0;
        }

        form {
            margin-bottom: 15px;
        }

        hr {
            margin: 20px 0;
        }

        p {
            text-align: center;
            font-size: 14px;
            margin: 0;
        }

        a {
            text-decoration: none;
        }

        textarea {
            width: 100%;
            height: 200px;
            border-radius: 10px;
            border: 1px solid black;
            padding: 10px 15px;
            font-size: 16px;
            box-sizing: border-box;
            resize: none;
        }
    </style>
</head>
<body>
    @auth
    <div class="post">
        <h1>Edit a Post</h1>
        <form action="/edit-post/{{$post->id}}" method="POST">
            @csrf
            @method('PUT')
            <div class="input-group">
                <label for="title">Title:</label><br>
                <input type="text" name="title" placeholder="Enter your title" value="{{$post->title}}">
                @error('title')
                    <div class="input-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="input-group">
                <label for="body">Body:</label><br>
                <textarea name="body" placeholder="Body content...">{{$post->body}}</textarea>
                @error('body')
                    <div class="input-error"></div>
                @enderror
            </div>

            <div style="display: flex; justify-content: center; align-items: center;">
                <button type="submit">Save Changes</button>
            </div>
        </form>
    </div>

    @endauth
</body>
</html>