@extends('admin.layouts.app')

@section('content')

        <div class="content-wrapper">

            <div class="row"> 

              <div class="col-lg-12 grid-margin stretch-card">

                <div class="card">

                  <div class="card-body">

                    <h4 class="card-title">Donation Report</h4> 

                    @session('success')

                      <div class="alert alert-success" role="alert"> 

                          {{ $value }}

                      </div>

                    @endsession

                    <div class="table-responsive">

                      <table  id="myTable2" class="table table-striped">

                        <thead>

                          <tr> 
                            <th>Participant Profile Name</th>
                            <th>Participant First Name</th>
                            <th>Participant Last Name</th> 
                            <th>Participant Class 1 Group</th>
                            <th>Participant Class 2 Group</th>
                            <th>Participant Class 3 Group</th>
                            <th>Participant Class 4 Group</th> 
                            <th>Event Name</th>
                            <th>List of Donors</th> 
                            <th>Donation</th>  
                            <th>Refunded Donation</th>  
                            <th>Business Name</th>  
                            <th>Website</th>  
                            <th>Donation Dates</th>  
                            <th>Refund Date/Time</th>  
                            <th>Bank Chargeback List</th>  
                            <th>Bank Chargeback Amount</th> 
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
                { data: 0},
                { data: 1},
                { data: 2},   
                { data: 6}, 
                { data: 7}, 
                { data: 8}, 
                { data: 9}, 
                { data: 15},
                { data: 17}, 
                { data: 10},  
                { data: 18},  
                { data: 19},  
                { data: 20},  
                { data: 21},  
                { data: 22},  
                { data: 23},  
                { data: 24} 
                // ...other columns
            ]
        });
</script>
@endsection