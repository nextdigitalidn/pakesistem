@foreach($locations as $id => $name)
    <button style="margin: 1px" class="btn btn-xs btn-primary" value="{{ $id }}">{{ $name }}</button>

@endforeach
