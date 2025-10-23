<div>
    <h1>Customer Details</h1>
    <div>
        <h2>{{ $customer->first_name }} {{ $customer->last_name }}</h2>
        <p>Contact: {{ $customer->contact }}</p>
        <p>Address: {{ $customer->address }}</p>
    </div>
    <br>
    <div>
        <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this customer?');">
            @csrf
            @method('DELETE')
            <button type="submit">Delete Customer</button>
        </form>
    </div>
    <br>
    <a href="{{ route('customers.edit', $customer->id) }}">Edit Customer</a> <br>
    <a href="{{ route('customers.index') }}">Back to Customer List</a>

</div>
