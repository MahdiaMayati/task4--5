<h1> Edit New Order</h1>
 EDIT
<form action="{{route('order.update',$edit->id)}}"  method="post">
    @method('put')
  @csrf
 <input type="text" name="name" value="{{$edit->name}}" > <br><br>
 <input type="text" name="history" value="{{$edit->history}}"><br><br>
 <input type="text" name="totalprice" value="{{$edit->totalprice}}"><br><br>
 <input type="submit" name="update"> <br> <br>

</form>

