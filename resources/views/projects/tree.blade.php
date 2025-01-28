@foreach($items as $category)
<li>{{ $category->tipo_content }}</li>
 
@if($category->parents->isNotEmpty())
    @include('projects.subtree', [
        'childs' => $category->parents
    ])
@endif
@endforeach