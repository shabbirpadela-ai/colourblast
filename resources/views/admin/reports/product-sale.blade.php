@extends('admin.layouts.app')

@section('content')

        <div class="content-wrapper">

            <div class="row"> 

              <div class="col-lg-12 grid-margin stretch-card">

                <div class="card">

                  <div class="card-body">

                    <h4 class="card-title">Product Sale Report</h4> 

                    @session('success')

                      <div class="alert alert-success" role="alert"> 

                          {{ $value }}

                      </div>

                    @endsession

                    <div class="table-responsive">

                      <table  id="myTable2" class="table table-striped">

                        <thead>

                          <tr> 
                            <th>Parent First Name</th>
                            <th>Parent Last Name</th>
                            <th>Parent Email</th>
                            <th>Event Name</th>
                            <th>Participant Profile Name</th>
                            <th>Participant First Name</th>
                            <th>Participant Last Name</th>
                            <th>Participant Class 1 Group</th>
                            <th>Participant Class 2 Group</th>
                            <th>Participant Class 3 Group</th>
                            <th>Participant Class 4 Group</th>
                            <th>Purchaser First Name</th>
                            <th>Purchaser Last Name</th>
                            <th>Purchaser Email</th>
                            <th>Purchaser Phone</th>
                            <th>Purchaser Street Address</th>
                            <th>Purchaser State</th>
                            <th>Purchaser Postcode</th>
                            <th>Order Date</th>
                            <th>Order Close Date</th>
                            <th>Item(s)</th>
                            <th>Quantity</th>
                            <th>Payment Status</th>
                            <th>Payment Type</th>
                            <th>Credit Card Details</th>
                            <th>IP Address</th>
                          </tr>

                        </thead>

                        <tbody> 
                           
                        </tbody>

                      </table>

                    </div>

                  </div>

                </div>

              </div>

            </div>

          </div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" />
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script> 
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script>
    $('#myTable2').DataTable({
            processing: true,
            serverSide: true, 
            scrollX: true,
            ordering: false,
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excelHtml5',
                    title: 'Profile Report', // This is the worksheet name
                    filename: 'Profile Report ' + new Date().toISOString().slice(0,10)
                },
                {
                    extend: 'pdfHtml5',
                    title: 'Profile Report',
                    filename: 'Profile Report '+ new Date().toISOString().slice(0,10) // No .pdf needed
                },
                {
                    extend: 'print',
                    title: 'Profile Report' // This is the print title, no filename option for print
                }
            ],
            ajax: {
                url: '{{ route("admin.ajaxReporting") }}', 
            },
            columns: [
                { data: 11, title: 'Parent First Name' }, 
                { data: 12, title: 'Parent Last Name' }, 
                { data: 13, title: 'Parent Email' }, 
                { data: 15, title: 'Event Name' }, 
                { data: 0, title: 'Participant Profile Name' },
                { data: 1, title: 'Participant First Name' },
                { data: 2, title: 'Participant Last Name' },
                { data: 6, title: 'Participant Class 1 Group' }, 
                { data: 7, title: 'Participant Class 2 Group' }, 
                { data: 8, title: 'Participant Class 3 Group' }, 
                { data: 9, title: 'Participant Class 4 Group' }, 
                { data: 11, title: 'Parent First Name' }, 
                { data: 12, title: 'Parent Last Name' }, 
                { data: 13, title: 'Parent Email' }, 
                { data: 14, title: 'Parent Phone' },
                { data: 26},
                { data: 26},
                { data: 26},
                { data: 26},
                { data: 26},
                { data: 26},
                { data: 26},
                { data: 26},
                { data: 26},
                { data: 26},
                { data: 26}
                // ...other columns
            ]
        });
</script>
@endsection