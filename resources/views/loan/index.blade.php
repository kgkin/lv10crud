<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>index page</title>
    <!-- FONTAWSOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <style>
        body{
            padding: 100px;
        }
        
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
         <div class="col-md-2"></div>
         <div class="col-md-8">
         <a href="{{ url('/loans') }}">
            <h5>Loan List</h5>
        </a>
           
            <!--Search form -->
          
            <div class="col-md-8">
            <a href="{{ url('/loans/create') }}">
            <!-- url('/loans/create') -->
                <button class="btn btn-primary btn-sm float-left mb-2">
                    <i class="fa fa-plus-circle"></i>Add New</button> 
            </a>            
           
  
             <!-- <div class="form-group"> -->
            
                <form method ="get" action="{{url('/loans/search') }}">
                    <div class="input-group float-left">
                        <input tye="search" class="form-control" name="search" placeholder="Search....."
                        value="{{ isset($search) ? $search : ''}}">
                        <button type="submit" class="btn btn-primary">Search</button>
                    </div>
                </form>
                </div>
   
           
            
            
                
            @if(Session('successAlert'))
            <div class="alert alert-success alert-dismissible show fade">
                <strong>{{ Session('successAlert') }}</strong>
                <button type="close" data-dismiss="alert">&times;</button>
            </div>
            @endif
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Total Amount</th>
                        <th>Remark</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($loans as $loan)
                   
                    <tr>
                        <td>{{ $loan->id }}</td>
                        <td>{{ $loan->name }}</td>
                        <td>{{ $loan->total_amount }}</td>
                        <td>{{ $loan->remark }}</td>Hashids::encode($sub['id']))
                        <td>
                            <form action="{{ url('/loans/'.$loan->id), Hashids::encode($loan['id']))}}" method="post">
                            @csrf
                            @method('delete')                            
                            <a href="{{ url('/loans/'.$loan->id.'/edit') }}">                            
                            <button type="button" class="btn btn-success btn-sm"><i class="fa fa-edit"></i>Edit</button>
                            </a>
                            <input type="hidden" name="page" value="{{ $loans->currentPage() }}">
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash"></i>Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {!! $loans->withQueryString()->links('pagination::bootstrap-5') !!}
         </div>
         <div class="col-md-2"></div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>