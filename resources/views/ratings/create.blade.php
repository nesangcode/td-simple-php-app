@extends('layout')

@section('content')
    <h1>Insert Rating</h1>

    @if($errors->any())
        <div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 20px;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('rating.store') }}" id="ratingForm">
        @csrf

        <div class="form-group">
            <label>Book Author :</label>
            <select name="author_id" id="author_id" required>
                <option value="">Select Author</option>
                @foreach($authors as $author)
                    <option value="{{ $author->id }}">{{ $author->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Book Name :</label>
            <select name="book_id" id="book_id" required>
                <option value="">Select Author First</option>
            </select>
        </div>

        <div class="form-group">
            <label>Rating :</label>
            <select name="rating" required>
                <option value="">Select Rating</option>
                @for($i = 1; $i <= 10; $i++)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
            </select>
        </div>

        <button type="submit">SUBMIT</button>
    </form>

    <script>
        document.getElementById('author_id').addEventListener('change', function() {
            var authorId = this.value;
            var bookSelect = document.getElementById('book_id');

            // Clear book dropdown
            bookSelect.innerHTML = '<option value="">Loading...</option>';

            if (authorId) {
                // Fetch books by author
                fetch('/books/by-author/' + authorId)
                    .then(response => response.json())
                    .then(data => {
                        bookSelect.innerHTML = '<option value="">Select Book</option>';
                        data.forEach(function(book) {
                            var option = document.createElement('option');
                            option.value = book.id;
                            option.textContent = book.title;
                            bookSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        bookSelect.innerHTML = '<option value="">Error loading books</option>';
                        console.error('Error:', error);
                    });
            } else {
                bookSelect.innerHTML = '<option value="">Select Author First</option>';
            }
        });
    </script>
@endsection
