<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class PythonServiceController extends Controller
{
    public function run()
    {
        $pythonPath = base_path('../python_app/.venv/bin/python');
        $scriptPath = base_path('../python_app/scripts/example.py');

        $process = new Process([
            $pythonPath,
            $scriptPath,
            'auto-ecole'
        ]);

        $process->run();

        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        return response()->json(
            json_decode($process->getOutput(), true)
        );
    }
}

