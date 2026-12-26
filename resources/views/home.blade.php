    
    <h1>Welcome to homepage</h1>
    <p>Olá, {{$name}}</p>
    <p>Seus hábitos são:</p>
    <ul>
        @foreach ($habits as $item)
            <li>{{$item}}</li>
        @endforeach
    </ul>
@auth
    <p>Você está logado!</p>
@endauth

@guest
    <p>voce nao esta logado</p>
@endguest