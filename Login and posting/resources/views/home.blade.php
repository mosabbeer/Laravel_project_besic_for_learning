<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=<, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
@auth
    <p>congrtulations</p>
    <form action="/logout" method="POST">
        @csrf
        <button>log out</button>
    </form>
     <div style="border: 5px solid black;">
        <h2>Create a new post</h2>
        <form action="/create-post" method="POST">
            @csrf
            <input type="text" name="title" placeholder="post title">
            <textarea name="body"  placeholder="body content...." ></textarea>
            <button>save post </button>
        </form>
     </div>
     <div style="border: 5px solid black;">
        <h2>all posts</h2>
        @foreach ( $posts as $post )
        <div sytle="background-color:gray;padding:10px;margin=5px">
        <h3>{{$post['title']}}</h3>
        {{ $post['body'] }}
        <p><a href="/edit-post/{{ $post->id}}">edit</a></p>
        <form action="/delete-post/{{$post->id}}"method="POST">
         @csrf
         @method('DELETE')
         <button>Delete</button>
        </form>
        </div>
            
        @endforeach
     </div>
@else

 <div style="border: 5px solid black;">
        <h2>Register</h2>
        <form action="/register" method="POST">
            @csrf
            <input type="text" name='name'placeholder="Enter name" name="name">
            <input type="text" name='email'placeholder="email">
            <input type="password" name='password' placeholder="password">
            <button>Register</button>
        </form>
    </div>
     <div style="border: 5px solid black;">
        <h2>Login</h2>
        <form action="/login" method="POST">
            @csrf
            <input type="text" name='loginname'placeholder="Enter name" name="name">
            <input type="password" name='loginpassword' placeholder="password">
            <button>Login</button>
        </form>
    </div>
@endauth

   
</body>
</html>
