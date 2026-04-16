<form action="/submit" method="post">
@csrf
<input type="text" name="name" placeholder="Enter name"> <br> <br>
<input type="text" name="email" placeholder="Enter Email"> <br> <br>
<button type="submit">Send</button>
</form>

@if ($errors->any())
    <ul style="color:red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif
    