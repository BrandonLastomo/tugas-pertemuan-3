@extends('app')

@section('content')
    <div class="content">
        <h1 class="pageWelcome">Welcome to Games Page!</h1>
        <a href="{{ route('game.add') }}">
            <button>Add Game</button>
        </a>
        <table>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Price</th>
                <th>Categories</th>
            </tr>
            @foreach ($games as $game)
            <tr>
                <td>{{ $game->title }}</td>
                <td>{{ $game->description }}</td>
                <td>{{ $game->price }}</td>
                <td>
                    @foreach ($game->categories as $category)
                        {{ $category->name }} @if (!$loop->last), @endif
                    @endforeach
                </td>
            </tr>
            @endforeach
        </table>
    </div>
@endsection