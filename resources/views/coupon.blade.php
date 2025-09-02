<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coupon</title>
</head>
<body>
    <h1>Create Coupon</h1>
    <form action="{{ route('coupon.create') }}" method="POST">
        @csrf <!-- CSRF token for security -->

        <div>
            <label for="name">Coupon Name:</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name')
                <span>{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="category_id">Select an Product category:</label>
            <select name="category_id" id="category_id" class="form-control">
                <option value="">-- Please Select --</option>
                @foreach($categories as $id => $name)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach
            </select>
        </div>

         <div>
            <label for="discount">Discount:</label>
            <input type="text" id="discount" name="discount" value="{{ old('discount') }}" required>
            @error('discount')
                <span>{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="start_date">Start date:</label>
            <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}" required>
            @error('start_date')
                <span>{{ $message }}</span>
            @enderror
        </div>

         <div>
            <label for="end_date">End date:</label>
            <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}" required>
            @error('end_date')
                <span>{{ $message }}</span>
            @enderror
        </div>


        <button type="submit">Submit</button>
    </form>
</body>
</html>
