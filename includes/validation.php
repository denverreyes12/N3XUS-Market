<?php
/**
 * validation.php — server-side form validation.
 *
 * Usage:
 *   $errors = validate($_POST, [
 *       'email'    => 'required|email|max:150',
 *       'password' => 'required|password',
 *       'confirm'  => 'required|same:password',
 *   ]);
 *   if ($errors) { ...show $errors['email'] under the field... }
 *
 * Rules: required, email, min:N, max:N (characters), numeric, integer,
 *        between:A,B (numbers), in:a,b,c, same:otherField, password, slug, name, regex:/.../
 * Only the FIRST failing rule per field is reported, so messages stay short.
 */

function validate(array $data, array $rules, array $labels = []): array
{
    $errors = [];

    foreach ($rules as $field => $ruleString) {
        $value = $data[$field] ?? '';
        $value = is_string($value) ? trim($value) : $value;
        $label = $labels[$field] ?? ucfirst(str_replace('_', ' ', $field));
        $ruleList = is_array($ruleString) ? $ruleString : explode('|', $ruleString);
        $isEmpty = ($value === '' || $value === null || $value === []);

        foreach ($ruleList as $rule) {
            [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);

            // Optional fields: skip other rules when empty.
            if ($name !== 'required' && $isEmpty) {
                continue;
            }
            if (!is_string($value) && $name !== 'required') {
                $errors[$field] = "$label is not valid.";
                break;
            }

            $error = null;
            switch ($name) {
                case 'required':
                    if ($isEmpty) $error = "$label is required.";
                    break;
                case 'email':
                    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) $error = 'Enter a valid email address, like name@example.com.';
                    break;
                case 'min':
                    if (mb_strlen($value) < (int)$param) $error = "$label must be at least $param characters.";
                    break;
                case 'max':
                    if (mb_strlen($value) > (int)$param) $error = "$label must be $param characters or fewer.";
                    break;
                case 'numeric':
                    if (!is_numeric($value)) $error = "$label must be a number.";
                    break;
                case 'integer':
                    if (!preg_match('/^-?\d+$/', $value)) $error = "$label must be a whole number.";
                    break;
                case 'between':
                    [$lo, $hi] = array_map('floatval', explode(',', (string)$param));
                    if (!is_numeric($value) || (float)$value < $lo || (float)$value > $hi) $error = "$label must be between $lo and $hi.";
                    break;
                case 'in':
                    if (!in_array($value, explode(',', (string)$param), true)) $error = "Choose a valid $label.";
                    break;
                case 'same':
                    if ($value !== (string)($data[$param] ?? '')) $error = 'Passwords do not match.';
                    break;
                case 'password':
                    $error = password_problem($value);
                    break;
                case 'slug':
                    if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $value)) $error = "$label can only use lowercase letters, numbers and dashes.";
                    break;
                case 'name':
                    // Letters (any language), spaces, apostrophes, dots and dashes.
                    if (!preg_match("/^[\p{L}][\p{L} .'\-]*$/u", $value)) $error = "$label can only contain letters, spaces, dots, apostrophes and dashes.";
                    break;
                case 'regex':
                    if (!preg_match((string)$param, $value)) $error = "$label is not in the right format.";
                    break;
            }

            if ($error !== null) {
                $errors[$field] = $error;
                break;
            }
        }
    }

    return $errors;
}

/** Password policy (same rules shown live on the register form). Returns null when OK. */
function password_problem(string $password): ?string
{
    if (strlen($password) < 8) return 'Password must be at least 8 characters.';
    if (strlen($password) > 72) return 'Password must be 72 characters or fewer.'; // bcrypt limit
    if (!preg_match('/[A-Z]/', $password)) return 'Password needs at least one uppercase letter.';
    if (!preg_match('/[a-z]/', $password)) return 'Password needs at least one lowercase letter.';
    if (!preg_match('/\d/', $password)) return 'Password needs at least one number.';
    return null;
}

/** Print an error message under a form field (escaped) — or nothing. */
function field_error(array $errors, string $field): string
{
    if (empty($errors[$field])) {
        return '';
    }
    return '<p class="field-error" id="' . e($field) . '-error">' . e($errors[$field]) . '</p>';
}

/** aria attributes that link an input to its error text for screen readers. */
function field_aria(array $errors, string $field): string
{
    return !empty($errors[$field]) ? ' aria-invalid="true" aria-describedby="' . e($field) . '-error"' : '';
}

/** Sticky form value: what the user typed last time (escaped). */
function old(array $old, string $field, string $default = ''): string
{
    $value = $old[$field] ?? $default;
    return e(is_string($value) ? $value : $default);
}
