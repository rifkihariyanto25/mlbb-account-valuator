<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Helpers\ScoreHelper;

class PredictionController extends Controller
{
    /**
     * Show the price prediction form
     */
    public function index()
    {
        // Load rank data from JSON
        $ranksPath = storage_path('app/data/mlbb_ranks.json');

        if (!file_exists($ranksPath)) {
            // Fallback data if JSON file doesn't exist
            $ranks = [
                ['rank_name' => 'Warrior', 'rank_image' => 'https://static.wikia.nocookie.net/mobile-legends/images/9/97/Warrior.png'],
                ['rank_name' => 'Elite', 'rank_image' => 'https://static.wikia.nocookie.net/mobile-legends/images/e/e3/Elite.png'],
                ['rank_name' => 'Master', 'rank_image' => 'https://static.wikia.nocookie.net/mobile-legends/images/6/6b/Master.png'],
                ['rank_name' => 'Grandmaster', 'rank_image' => 'https://static.wikia.nocookie.net/mobile-legends/images/2/28/Grandmaster.png'],
                ['rank_name' => 'Epic', 'rank_image' => 'https://static.wikia.nocookie.net/mobile-legends/images/2/26/Epic.png'],
                ['rank_name' => 'Legend', 'rank_image' => 'https://static.wikia.nocookie.net/mobile-legends/images/1/10/Legend.png'],
                ['rank_name' => 'Mythic', 'rank_image' => 'https://static.wikia.nocookie.net/mobile-legends/images/e/ec/Mythic.png'],
                ['rank_name' => 'Mythical Honor', 'rank_image' => 'https://static.wikia.nocookie.net/mobile-legends/images/c/c8/Mythical_Honor.png'],
                ['rank_name' => 'Mythical Glory', 'rank_image' => 'https://static.wikia.nocookie.net/mobile-legends/images/4/42/Mythical_Glory.png'],
                ['rank_name' => 'Mythical Immortal', 'rank_image' => 'https://static.wikia.nocookie.net/mobile-legends/images/3/3c/Mythical_Immortal.png'],
            ];
        } else {
            $ranks = json_decode(file_get_contents($ranksPath), true);
        }

        return view('prediction.index', compact('ranks'));
    }

    /**
     * Predict account price using ML model
     */
    public function predict(Request $request)
    {
        // Validate input - User only inputs 5 fields
        $validator = Validator::make($request->all(), [
            'rank' => 'required|string',
            'koleksi' => 'nullable|string',
            'jumlah_skin' => 'required|integer|min:0',
            'winrate' => 'required|numeric|min:0|max:100',
            'total_match' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Auto-calculate all scores using ScoreHelper
            $scores = ScoreHelper::calculateAllScores([
                'rank' => $request->rank,
                'koleksi' => $request->koleksi,
                'winrate' => (float)$request->winrate,
                'total_match' => (int)$request->total_match,
            ]);

            // Prepare input data with all 9 features (Raw + Score)
            $inputData = [
                'rank' => $request->rank,
                'score_rank' => $scores['score_rank'],
                'koleksi' => $request->koleksi ?? 'Unknown',
                'jumlah_skin' => (int)$request->jumlah_skin,
                'score_koleksi' => $scores['score_koleksi'],
                'winrate' => (float)$request->winrate,
                'score_winrate' => $scores['score_winrate'],
                'total_match' => (int)$request->total_match,
                'score_total_match' => $scores['score_total_match'],
            ];

            // Call Python prediction script
            $result = $this->callPythonPredictor($inputData);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'prediction' => $result['predicted_price'],
                    'formatted_price' => 'Rp ' . number_format($result['predicted_price'], 0, ',', '.'),
                    'input_features' => $result['input_features'],
                    'calculated_scores' => $scores  // Return calculated scores for user info
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'error' => $result['error'] ?? 'Prediction failed'
                ], 500);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Call Python prediction script
     */
    private function callPythonPredictor($inputData)
    {
        // Path to Python script (updated to v2)
        $pythonScript = base_path('machinelearning/predict_v2.py');
        $pythonExecutable = 'python'; // or 'python3' depending on system

        // Create temporary JSON file to avoid shell escaping issues
        $tempFile = base_path('machinelearning/temp_input.json');
        file_put_contents($tempFile, json_encode($inputData));

        // Build command - use absolute paths
        $mlPath = base_path('machinelearning');
        $pythonScript = $mlPath . DIRECTORY_SEPARATOR . 'predict_v2.py';
        $tempFileArg = '@' . $mlPath . DIRECTORY_SEPARATOR . 'temp_input.json';

        // For Windows, use pushd/popd or just run with full paths
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $command = "cd /d \"{$mlPath}\" && {$pythonExecutable} predict_v2.py @temp_input.json 2>&1";
        } else {
            $command = "cd \"{$mlPath}\" && {$pythonExecutable} predict_v2.py @temp_input.json 2>&1";
        }

        // Execute command with timeout
        $output = shell_exec($command);

        // Clean up temp file
        @unlink($tempFile);

        // Extract JSON from output (filter warnings)
        // Look for the last line that starts with { and ends with }
        $lines = explode("\n", trim($output));
        $jsonOutput = null;

        foreach (array_reverse($lines) as $line) {
            $trimmedLine = trim($line);
            if (str_starts_with($trimmedLine, '{') && str_ends_with($trimmedLine, '}')) {
                $jsonOutput = $trimmedLine;
                break;
            }
        }

        if (!$jsonOutput) {
            return [
                'success' => false,
                'error' => 'No valid JSON output found. Raw output: ' . substr($output, 0, 500)
            ];
        }

        // Parse JSON output
        $result = json_decode($jsonOutput, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return [
                'success' => false,
                'error' => 'Failed to parse prediction result: ' . json_last_error_msg()
            ];
        }

        return $result;
    }

    /**
     * Get available rank options
     */
    public function getRankOptions()
    {
        $metadataPath = base_path('machinelearning/model_metadata.json');

        if (file_exists($metadataPath)) {
            $metadata = json_decode(file_get_contents($metadataPath), true);
            return response()->json([
                'success' => true,
                'ranks' => $metadata['rank_classes'] ?? [],
                'koleksi' => $metadata['koleksi_classes'] ?? []
            ]);
        }

        return response()->json([
            'success' => false,
            'error' => 'Metadata not found'
        ], 404);
    }
}
