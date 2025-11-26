<h1> Create New Order</h1>
  Add
<form action="{{route('order.store')}}"  method="post">
  @csrf
 <input type="text" name="name" placeholder="plase enter uour name" > <br><br>
 <input type="text" name="history" placeholder="plase enter your history"><br><br>
 <input type="text" name="totalprice" placeholder="plase enter your totalprice"><br><br>
 <input type="submit" name="Add"> <br> <br>
 {{-- <button type="submit" value="submit"></button> --}}
</form>
