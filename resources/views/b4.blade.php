<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Máy tính & Giải phương trình</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 50px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 450px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="number"], input[type="text"] {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .radio-group {
            margin: 20px 0;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }
        .radio-item {
            display: flex;
            align-items: center;
            background: #f9f9f9;
            padding: 5px 10px;
            border-radius: 4px;
            border: 1px solid #eee;
        }
        .radio-item input {
            margin-right: 5px;
        }
        
        button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        button:hover {
            background-color: #0056b3;
        }
        .btn-group {
            display: flex;
            gap: 10px;
        }
        .btn-reset {
            background-color: #6c757d;
        }
        .btn-reset:hover {
            background-color: #5a6268;
        }
        .error-msg {
            color: red;
            font-size: 0.9em;
            margin-top: 5px;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Máy tính & Giải phương trình</h2>
    
    <form action="{{ route('solve.equation') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="a">Nhập số a:</label>
            <input type="text" name="a" id="a" value="{{ old('a', $a ?? '') }}">
            @error('a')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="b">Nhập số b:</label>
            <input type="text" name="b" id="b" value="{{ old('b', $b ?? '') }}">
            @error('b')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mode-selector">
            <label>Chọn chức năng:</label>
            <div style="display: flex; gap: 20px; align-items: center; margin-top: 10px;">
                <label style="font-weight: normal; cursor: pointer;">
                    <input type="radio" name="main_mode" value="solve" onchange="toggleCalc()" {{ (!isset($operation) || $operation == 'solve') ? 'checked' : '' }}> Giải phương trình bậc nhất
                </label>
                <label style="font-weight: normal; cursor: pointer;">
                    <input type="radio" name="main_mode" value="calc" onchange="toggleCalc()" {{ (isset($operation) && $operation != 'solve') ? 'checked' : '' }}> Bảng tính
                </label>
            </div>
        </div>

        <div class="radio-group" id="calc_section" style="{{ (!isset($operation) || $operation == 'solve') ? 'display: none;' : 'display: flex;' }}">
            <label style="width: 100%; text-align: center; margin-bottom: 5px;">Chọn phép tính:</label>
            <div class="radio-item">
                <input type="radio" name="operation" id="add" value="add" {{ (isset($operation) && $operation == 'add') || (!isset($operation) || $operation == 'solve') ? 'checked' : '' }}>
                <label for="add" style="margin-bottom:0; font-weight:normal;">Cộng</label>
            </div>
            <div class="radio-item">
                <input type="radio" name="operation" id="sub" value="sub" {{ (isset($operation) && $operation == 'sub') ? 'checked' : '' }}>
                <label for="sub" style="margin-bottom:0; font-weight:normal;">Trừ</label>
            </div>
            <div class="radio-item">
                <input type="radio" name="operation" id="mul" value="mul" {{ (isset($operation) && $operation == 'mul') ? 'checked' : '' }}>
                <label for="mul" style="margin-bottom:0; font-weight:normal;">Nhân</label>
            </div>
            <div class="radio-item">
                <input type="radio" name="operation" id="div" value="div" {{ (isset($operation) && $operation == 'div') ? 'checked' : '' }}>
                <label for="div" style="margin-bottom:0; font-weight:normal;">Chia</label>
            </div>
        </div>
        
        <div class="btn-group">
            <button type="submit">Tính</button>
            <button type="button" class="btn-reset" onclick="document.getElementById('a').value=''; document.getElementById('b').value=''; document.querySelectorAll('.error-msg').forEach(e => e.remove()); let res = document.querySelector('.result'); if(res) res.remove(); document.getElementById('a').focus();">Reset</button>
        </div>
    </form>

    @if(isset($result))
        <div class="result">
            {{ $result }}
        </div>
    @endif
</div>

<script>
    function toggleCalc() {
        let mode = document.querySelector('input[name="main_mode"]:checked').value;
        let calcSection = document.getElementById('calc_section');
        if(mode === 'calc') {
            calcSection.style.display = 'flex';
        } else {
            calcSection.style.display = 'none';
        }
    }
</script>

</body>
</html>