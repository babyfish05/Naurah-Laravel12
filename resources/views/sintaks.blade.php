<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sintaks Dasar Blade</title>
</head>
<body>
    <p>selamat datang {{ $nama }}</p>
    {{-- ini rawr echo --}}
    <p>selamat datang {!! $alamat !!}</p> 
    <a href="{{ route('hai')}}">hai</a>
    <p>ID penggunaa {{ $id }}</p>

    {{-- struktur kontrol --}}
    @if ($nilai>50)
        <b>{{ $nilai }} Lulus Grade A</b>
    @elseif($nilai > 70)
        <b>{{ $nilai }}Lulus grade B</b>
    @else
        <b>{{ $nilai }} tidak lulus</b>
    @endif

    {{--looping --}}
    @for ($i = 0; $i < 5; $i++)
        {{ $i }}
    @endfor
    
    <ol>
    @foreach ($buah as $item)
      <li>  {{ $item}} </li>
    @endforeach
    <ol>
</body>
</html>