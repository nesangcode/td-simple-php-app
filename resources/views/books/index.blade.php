@extends('layout')

@section('content')
    <h1>List of Books</h1>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('books.index') }}">
        <div class="form-group">
            <label>List shown :</label>
            <select name="limit">
                @for($i = 10; $i <= 100; $i += 10)
                    <option value="{{ $i }}" {{ $limit == $i ? 'selected' : '' }}>{{ $i }}</option>
                @endfor
            </select>
        </div>

        <div class="form-group">
            <label>Search :</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Search by book or author name">
        </div>

        <button type="submit">SUBMIT</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Book Name</th>
                <th>Category Name</th>
                <th>Author Name</th>
                <th>Average Rating</th>
                <th>Voter</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $index => $book)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->category_name }}</td>
                    <td>{{ $book->author_name }}</td>
                    <td>{{ number_format($book->average_rating, 2) }}</td>
                    <td>{{ $book->voter_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">No books found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
