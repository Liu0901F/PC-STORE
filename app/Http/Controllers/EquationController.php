<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EquationController extends Controller
{
    public function index()
    {
        return view('b4');
    }

    public function solve(Request $request)
    {
        $request->validate([
            'a' => 'required|numeric',
            'b' => 'required|numeric',
        ], [
            'a.required' => 'Hệ số a không được để trống.',
            'a.numeric' => 'Hệ số a phải là một số (số nguyên hoặc số thực).',
            'b.required' => 'Hệ số b không được để trống.',
            'b.numeric' => 'Hệ số b phải là một số (số nguyên hoặc số thực).',
        ]);

        $a = (float)$request->input('a');
        $b = (float)$request->input('b');
        
        $main_mode = $request->input('main_mode');
        if ($main_mode === 'solve') {
            $operation = 'solve';
        } else {
            $operation = $request->input('operation', 'add');
        }

        $result = '';

        if ($operation == 'solve' || empty($operation)) {
            if ($a == 0) {
                if ($b == 0) {
                    $result = "Phương trình vô số nghiệm.";
                } else {
                    $result = "Phương trình vô nghiệm.";
                }
            } else {
                $x = -$b / $a;
                $result = "Nghiệm của phương trình là x = " . number_format($x, 2);
            }
        } elseif ($operation == 'add') {
            $result = "$a + $b = " . number_format($a + $b, 2);
        } elseif ($operation == 'sub') {
            $result = "$a - $b = " . number_format($a - $b, 2);
        } elseif ($operation == 'mul') {
            $result = "$a * $b = " . number_format($a * $b, 2);
        } elseif ($operation == 'div') {
            if ($b == 0) {
                $result = "Không thể chia cho 0.";
            } else {
                $result = "$a / $b = " . number_format($a / $b, 2);
            }
        }

        return view('b4', compact('a', 'b', 'result', 'operation'));
    }
}
