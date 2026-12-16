<?php

namespace App\Http\Controllers;

use App\Models\Tool;
use Illuminate\Http\Request;

class ScriptGeneratorController extends Controller
{
    public function download(Request $request)
    {
        $validated = $request->validate([
            'semester' => 'required|integer|in:1,2,3',
            'os'       => 'required|in:windows,macos',
        ]);

        $semester = $validated['semester'];
        $os = $validated['os'];

        $tools = Tool::whereHas('courses', fn ($q) => $q->where('semester', $semester))
            ->where('install_type', 'script')
            ->get();

        if ($os === 'windows') {
            $filename = "setup-binus-cs-sem{$semester}.bat";
            $lines = [
                "@echo off",
                "echo ================================================",
                "echo  HOW TO COMSCI - BINUS CS SEM {$semester} AUTO INSTALLER",
                "echo ================================================",
                "",
            ];
            foreach ($tools as $tool) {
                if ($tool->win_install_cmd) {
                    $lines[] = "echo Installing {$tool->name} ({$tool->recommended_version})...";
                    $lines[] = $tool->win_install_cmd;
                }
            }
            $lines[] = "echo Selesai! Silakan restart terminal / VS Code.";
            $lines[] = "pause";
        } else {
            $filename = "setup-binus-cs-sem{$semester}.sh";
            $lines = [
                "#!/bin/bash",
                "echo '================================================'",
                "echo ' HOW TO COMSCI - BINUS CS SEM {$semester} AUTO INSTALLER'",
                "echo '================================================'",
                "",
            ];
            foreach ($tools as $tool) {
                if ($tool->mac_install_cmd) {
                    $lines[] = "echo 'Installing {$tool->name} ({$tool->recommended_version})...'";
                    $lines[] = $tool->mac_install_cmd;
                }
            }
            $lines[] = "echo 'Selesai! Silakan restart terminal / VS Code.'";
        }

        $content = implode("\n", $lines);

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, $filename, ['Content-Type' => 'text/plain']);
    }
}