<h1>ALL The Order</h1>
<table>
<th>id</th>
<th>name</th>
<th>history</th>
<th>totalprice</th>
@foreach ($index as $item)
<tr>
<td>{{$item->id}}</td>
<td>{{$item->name}}</td>
<td>{{$item->history}}</td>
<td>{{$item->totalprice}}</td>
<td>
    <a href="{{route('order.create')}}">Add</a>
    <br>
    <a href="{{route('order.edit',$item->id)}}">Edit</a>
    <br>
    <form action="{{route('order.destroy',$item->id)}}" method="post">
        @method('delete')
        @csrf
        <button type="submit" >Delete</button>
    </form>
</td>
</tr>
@endforeach
</table>
