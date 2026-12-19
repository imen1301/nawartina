<div class="fld"><label>Vérification : combien font {{ $question }} ?</label><input type="text" name="captcha" inputmode="numeric" autocomplete="off" maxlength="3" required>@error('captcha')<div class="err-t">{{ $message }}</div>@enderror</div>
<div class="hp" aria-hidden="true"><label>Ne pas remplir ce champ <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
