<ul>
    @foreach($childs as $child)
        <li>
            @if ($child->articles->count())
            <a href="/marchand/category/{{ $child->id }}">{{ $child->name }}</a>
            @else
            {{ $child->name }}
            @endif
        @if(count($child->children))
            @include('includes.manageChild',['childs' => $child->children])
        @endif
        </li>
    @endforeach
</ul>
