<div>
    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        @method("POST")
        <input type="email" name="email" >
        <input type="password" name="password" >
        <button type="submit"></button>

    </form>
</div>
