<!DOCTYPE html>
<html>
<head>
    <title>Bookstore SPA</title>
     <title>Bookstore SPA</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>

<h1>📚 Bookstore </h1>

<div>
    <input id="title" placeholder="Title">
    <input id="author" placeholder="Author">
    <input id="isbn" placeholder="ISBN">
    <input type="date" id="published_date">
    <button onclick="addBook()">Add Book</button>
</div>

<hr>

<div id="books"></div>

<script>

let editingId = null;

async function fetchBooks() {
    const res = await fetch('/api/books');
    const data = await res.json();

    const container = document.getElementById('books');
    container.innerHTML = '';

    data.forEach(book => {
        container.innerHTML += `
            <div class="book">
                <b>${book.title}</b> - ${book.author}
                <button onclick="editBook(${book.id}, '${book.title}', '${book.author}', '${book.isbn}', '${book.published_date}')">Edit</button>
                <button onclick="deleteBook(${book.id})">Delete</button>
            </div>
        `;
    });
}

async function addBook() {
    const payload = {
        title: title.value,
        author: author.value,
        isbn: isbn.value,
        published_date: published_date.value
    };

    if (editingId) {
        await fetch(`/api/books/${editingId}`, {
            method: 'PUT',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(payload)
        });
        editingId = null;
    } else {
        await fetch('/api/books', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(payload)
        });
    }

    clearForm();
    fetchBooks();
}

function editBook(id, t, a, i, p) {
    editingId = id;
    title.value = t;
    author.value = a;
    isbn.value = i;
    published_date.value = p;
}

async function deleteBook(id) {
    await fetch(`/api/books/${id}`, { method: 'DELETE' });
    fetchBooks();
}

function clearForm() {
    title.value = '';
    author.value = '';
    isbn.value = '';
    published_date.value = '';
}

fetchBooks();

</script>

</body>
</html>