<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>create page</title>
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
            <div class="col-md-3"></div>
            <div class="col-md-6">
                <h5>Update Loan</h5>
               <form action="{{ url('/loans/'.$loan->id) }}" method="post">
                @csrf
                @method('put')
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="Enter Loan Name" 
                    value="{{ $loan->name ?? old('name') }}">
                </div>
                <div class="form-group">
                    <label for="total_amount">Total Amount</label>
                    <input type="text" name="total_amount" id="total_amount" class="form-control @error('total_amount') is-invalid @enderror" placeholder="Enter Total Amount"
                    value="{{ $loan->total_amount ?? old('total_amount') }}">
                </div>
                <div class="form-group">
                    <label for="remark">Remark</label>
                    <textarea name="remark" id="remark" rows="3" class="form-control @error('remark') is-invalid @enderror" placeholder="Enter Loan Item">{{ $loan->remark ?? old('remark') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
               </form>
            </div>
            <div class="col-md-3"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

</body>
</html> 