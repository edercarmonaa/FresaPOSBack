<div class="fields">
    <label>Nombre completo<input required name="name" maxlength="150" value="{{ old('name',$person->name ?? '') }}"></label>
    <label>Usuario<input required name="username" autocomplete="off" minlength="3" maxlength="64" value="{{ old('username',$person->username ?? '') }}"></label>
</div>
