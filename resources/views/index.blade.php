<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>API RESPONSE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  </head>
  <body>
    <div class="container py-5">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                <div class="card">
                    <div class="card-header">
                        <h1>Home</h1>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('generate-product') }}" method="POST">
                            @csrf
                            <div class="mb-3 py-2">
                                <label for="name">Name</label>
                                <input type="text" name="type" id="type" class="form-control" placeholder="Enter your name" required>
                                @error('type')
                                    <span text-danger>{{ $message }}</span>
                                @enderror
                                <button type="submit" class="btn btn-primary mt-3">Submit</button>
                            </div>
                        </form>
                        @isset($generated)
                        <div class="mt-4 bg-white border rounded" style="white-space: pre-wrap;">
                            <strong>API RESPONSE</strong>
                            <P class="mx-5">{{ $generated }}</P>
                        </div>
                        @endisset
                    </div>
                </div>
            </div>
        </div>
    </div>



  </body>
</html>
