<x-field name="password" label="Kata sandi baru (minimal 12 karakter)" type="password" minlength="12" maxlength="72" autocomplete="new-password" :required="$required ?? true" />
<x-field name="password_confirmation" label="Konfirmasi kata sandi baru" type="password" maxlength="72" autocomplete="new-password" :required="$required ?? true" />
