<div>
    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        @method("POST")
        <input type="email" name="email" >
        <input type="password" name="passwo" >

    </form>
</div>
