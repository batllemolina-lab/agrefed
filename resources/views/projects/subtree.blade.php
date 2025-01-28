<ul> 
    @foreach($childs as $parent)
        <li>
            {{ $parent->name }}
 
            @if($parent->parents->isNotEmpty())
                @include('projects.subtree', [
                    'childs' => $parent->parents
                ])
            @endif
        </li>
    @endforeach
</ul>