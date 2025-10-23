<div>
    <div>
        <a href="{{ route('customers.create') }}">Create New Customer</a>
    </div>
    @foreach ($customers as $customer)
    <div>
        <h2><a href={{route('customers.show', $customer->id)}}> {{ $customer->first_name }} {{ $customer->last_name }}</a></h2>
        <p>Contact: {{ $customer->contact }}</p>
        <p>Address: {{ $customer->address }}</p>
    </div>
    @endforeach
</div>
