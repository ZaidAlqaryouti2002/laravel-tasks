<h1>Edit User</h1>

<form action="{{ route('updateUser', ['id' => $user->id]) }}" method="POST">
    @csrf
    @method('PATCH')

    <label for="name">Full Name</label>
    <input type="text" id="name" name="name"
           value="{{ old('name', $user->name) }}" required>
    @error('name')
        <p>{{ $message }}</p>
    @enderror

    <label for="email">Email Address</label>
    <input type="email" id="email" name="email"
           value="{{ old('email', $user->email) }}" required>
    @error('email')
        <p>{{ $message }}</p>
    @enderror

    <button type="submit">Save</button>
</form>