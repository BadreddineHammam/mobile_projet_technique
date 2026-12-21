<!DOCTYPE html>
<html>
<head>
    <title>Simple Calculator</title>
</head>
<body style="font-family: sans-serif; padding: 30px;">
    <h2>Simple Calculator</h2>

    <form method="GET" action="/calculator">
        <input type="number" step="any" name="a" value="{{ request('a') }}" placeholder="First number" required>
        <select name="op">
            <option value="+" {{ request('op') === '+' ? 'selected' : '' }}>+</option>
            <option value="-" {{ request('op') === '-' ? 'selected' : '' }}>-</option>
            <option value="*" {{ request('op') === '*' ? 'selected' : '' }}>*</option>
            <option value="/" {{ request('op') === '/' ? 'selected' : '' }}>/</option>
        </select>
        <input type="number" step="any" name="b" value="{{ request('b') }}" placeholder="Second number" required>
        <button type="submit">Calculate</button>
    </form>

    @if(!is_null($result))
        <h3>Result: {{ $result }}</h3>
    @endif
</body>
</html>