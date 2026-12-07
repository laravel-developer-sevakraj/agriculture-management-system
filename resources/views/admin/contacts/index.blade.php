

@extends('admin.adminlayout')

@section('title', 'Contact Data')

@section('content')


<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class=" text-success m-auto fw-bold text-decoration-underline">Contact Data</h2>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Message</th>
                       
                    </tr>
                </thead>

                <tbody>
                    @forelse($contacts as $contact)
                        <tr>
                            <td> {{ $contacts->firstItem() + $loop->index }}</td>
                            <td>{{ $contact->name }}</td>
                            <td>{{ $contact->email }}</td>
                            <td>{{ $contact->phonenumber }}</td>
                            <td>{{ $contact->message }}</td>
     
</td>
                           </tr>
                    @empty
                    
                        <tr>
                            <td colspan="5" class="text-center">
                                No contact data found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection