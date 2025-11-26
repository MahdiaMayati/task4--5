<h1>ALL The Order SoftDelete</h1>
<table>
<th>id</th>
<th>name</th>
<th>history</th>
<th>totalprice</th>
<th>soft delete</th>

@foreach ($softD as $item)
<tr>
<td>{{$item->id}}</td>
<td>{{$item->name}}</td>
<td>{{$item->history}}</td>
<td>{{$item->totalprice}}</td>
<td>{{$item->deleted_at}}</td>

<td>
    <a href="{{route('order.create')}}">Add</a>
    <br>
    <a href="{{route('order.edit',$item->id)}}">Edit</a>
    <br>
    <form action="{{route('restor',$item->id)}}" method="get">
        @csrf
        <button type="submit" >Restore</button>
    </form>
    <form action="{{route('HardDelete',$item->id)}}" method="post">
        @method('delete')
        @csrf
        <button type="submit" >HardDelete</button>
    </form>
</td>
</tr>
@endforeach
</table>
