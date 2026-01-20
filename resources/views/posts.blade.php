<h1>Publicaciones</h1>

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>User ID</th>
        <th>Título</th>
        <th>Excerpt</th>
        <th>Views</th>
        <th>Categoría</th>
        <th>Publicado</th>
        <th>Published at</th>
    </tr>

    @foreach ($posts as $post)
        <tr>
            <td>{{ $post->id }}</td>
            <td>{{ $post->user_id }}</td>
            <td>{{ $post->title }}</td>
            <td>{{ $post->excerpt }}</td>
            <td>{{ $post->views }}</td>
            <td>{{ $post->category }}</td>
            <td>{{ $post->is_published ? 'Sí' : 'No' }}</td>
            <td>{{ $post->published_at }}</td>
        </tr>
    @endforeach
</table>
