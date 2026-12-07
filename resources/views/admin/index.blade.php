

@extends('admin.adminlayout')
@section('content')


        <!-- Dashboard Content -->
        <div class="container-fluid p-4">

            <h2 class="mb-4">Welcome to GreenFarm Admin 👋</h2>

            <div class="row g-4">

                <!-- Crops -->
                <div class="col-md-4">

                    <div class="card border-0 shadow-sm p-4">

                        <div class="d-flex justify-content-between">

                            <div>
                                <h6 class="text-muted">Total Crops</h6>
                                <h2>6</h2>
                            </div>

                            <i class="bi bi-flower1 fs-1 text-success"></i>

                        </div>

                    </div>

                </div>


                <!-- Services -->
                <div class="col-md-4">

                    <div class="card border-0 shadow-sm p-4">

                        <div class="d-flex justify-content-between">

                            <div>
                                <h6 class="text-muted">Services</h6>
                                <h2>6</h2>
                            </div>

                            <i class="bi bi-gear fs-1 text-success"></i>

                        </div>

                    </div>

                </div>


                <!-- Messages -->
                <div class="col-md-4">

                    <div class="card border-0 shadow-sm p-4">

                        <div class="d-flex justify-content-between">

                            <div>
                                <h6 class="text-muted">Contacts</h6>
                                <h2>{{ $totalContacts }}</h2>
                            </div>
                          
                            <i class="bi bi-envelope fs-1 text-success"></i>
                            

                        </div>
                    </div>

                </div>

            </div>


            <!-- Recent Activity -->

            <div class="card border-0 shadow-sm mt-5">

                <div class="card-body">

                    <h4 class="mb-4">Recent Activity</h4>

                    <table class="table table-hover">

                        <thead>
                           <tbody>
    @forelse($recentContacts as $contact)

        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>{{ $contact->name }}</td>

            <td>Contact Message</td>

            <td>
                <span class="badge bg-warning text-dark">
                    New
                </span>
            </td>
        </tr>

    @empty

        <tr>
            <td colspan="4" class="text-center">
                No contact messages found.
            </td>
        </tr>

    @endforelse
</tbody>
                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
