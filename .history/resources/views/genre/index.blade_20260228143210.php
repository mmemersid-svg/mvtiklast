<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>gemre</p>
    <table border="1">
        <thead>
            <tr>
                <td>id</td>
                <td>name</td>
            </tr>
        </thead>
        <tbody>
            @forelse ($genres as $genre)
                <tr>
                    <td>{{ $genre->id }}</td>
                    <td>{{ $genre->name }}</td>
                    <td></td><a href="{{ route('genre.edit', $genre->id) }}"><button>submit</button></a>
                </tr>
            @empty
                
            @endforelse
        </tbody>
    </table>
    <a href="{{ route('genre.create') }}"><button>button</button></a>
</body>
</html>
