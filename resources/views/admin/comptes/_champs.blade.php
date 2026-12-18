{{-- Champs communs création / modification. Variable : $user --}}
<p>
    <label for="name">Nom complet *</label><br>
    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255">
    @error('name') <br><span style="color: red">{{ $message }}</span> @enderror
</p>

<p>
    <label for="email">Email *</label><br>
    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255">
    @error('email') <br><span style="color: red">{{ $message }}</span> @enderror
</p>

<p>
    <label for="role">Rôle *</label><br>
    <select id="role" name="role" required>
        <option value="">— Choisir —</option>
        @foreach (\App\Models\User::ROLES as $r)
            <option value="{{ $r }}" @selected(old('role', $user->role) === $r)>{{ ucfirst($r) }}</option>
        @endforeach
    </select>
    @error('role') <br><span style="color: red">{{ $message }}</span> @enderror
</p>
