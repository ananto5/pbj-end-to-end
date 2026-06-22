<?php

namespace App\Http\Controllers;

use App\Models\WorkflowDefinition;
use App\Models\WorkflowStepDefinition;
use App\Models\ProcurementMethod;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class WorkflowController extends Controller
{
    public function indexDefinitions(Request $request): JsonResponse
    {
        $query = WorkflowDefinition::with(['procurementMethod', 'steps']);

        if ($request->filled('procurement_method_id')) {
            $query->where('procurement_method_id', $request->input('procurement_method_id'));
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $perPage = $request->input('per_page', 15);
        $definitions = $query->orderBy('name')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $definitions,
        ]);
    }

    public function storeDefinition(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:workflow_definitions,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'procurement_method_id' => 'required|exists:procurement_methods,id',
            'steps' => 'nullable|array',
            'steps.*.code' => 'required_with:steps|string',
            'steps.*.name' => 'required_with:steps|string|max:255',
            'steps.*.sequence' => 'required_with:steps|integer|min:1',
            'steps.*.assignee_role' => 'nullable|string',
            'steps.*.sla_days' => 'nullable|integer|min:0',
            'steps.*.is_skippable' => 'boolean',
        ]);

        $definition = DB::transaction(function () use ($validated) {
            $definition = WorkflowDefinition::create([
                'code' => $validated['code'],
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'procurement_method_id' => $validated['procurement_method_id'],
                'is_active' => true,
                'version' => 1,
            ]);

            if (!empty($validated['steps'])) {
                foreach ($validated['steps'] as $step) {
                    $definition->steps()->create([
                        'code' => $step['code'],
                        'name' => $step['name'],
                        'description' => $step['description'] ?? null,
                        'sequence' => $step['sequence'],
                        'assignee_role' => $step['assignee_role'] ?? null,
                        'sla_days' => $step['sla_days'] ?? null,
                        'is_skippable' => $step['is_skippable'] ?? false,
                        'checklist' => $step['checklist'] ?? [],
                        'required_documents' => $step['required_documents'] ?? [],
                    ]);
                }
            }

            return $definition;
        });

        return response()->json([
            'success' => true,
            'message' => 'Definisi workflow berhasil dibuat.',
            'data' => $definition->load('steps'),
        ], 201);
    }

    public function showDefinition(int $id): JsonResponse
    {
        $definition = WorkflowDefinition::with([
            'procurementMethod',
            'steps',
            'workflowInstances',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $definition,
        ]);
    }

    public function updateDefinition(Request $request, int $id): JsonResponse
    {
        $definition = WorkflowDefinition::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'procurement_method_id' => 'sometimes|required|exists:procurement_methods,id',
            'is_active' => 'sometimes|boolean',
        ]);

        $definition->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Definisi workflow berhasil diperbarui.',
            'data' => $definition->fresh('procurementMethod', 'steps'),
        ]);
    }

    public function destroyDefinition(int $id): JsonResponse
    {
        $definition = WorkflowDefinition::findOrFail($id);

        if ($definition->workflowInstances()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Workflow tidak dapat dihapus karena sudah digunakan.',
            ], 422);
        }

        $definition->delete();

        return response()->json([
            'success' => true,
            'message' => 'Definisi workflow berhasil dihapus.',
        ]);
    }

    public function storeStep(Request $request, int $definitionId): JsonResponse
    {
        $definition = WorkflowDefinition::findOrFail($definitionId);

        $validated = $request->validate([
            'code' => 'required|string|unique:workflow_step_definitions,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sequence' => 'required|integer|min:1',
            'assignee_role' => 'nullable|string',
            'sla_days' => 'nullable|integer|min:0',
            'is_skippable' => 'boolean',
            'checklist' => 'nullable|array',
            'required_documents' => 'nullable|array',
        ]);

        $step = $definition->steps()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Langkah workflow berhasil ditambahkan.',
            'data' => $step,
        ], 201);
    }

    public function updateStep(Request $request, int $definitionId, int $stepId): JsonResponse
    {
        $step = WorkflowStepDefinition::where('workflow_definition_id', $definitionId)
            ->findOrFail($stepId);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'sequence' => 'sometimes|required|integer|min:1',
            'assignee_role' => 'nullable|string',
            'sla_days' => 'nullable|integer|min:0',
            'is_skippable' => 'boolean',
            'checklist' => 'nullable|array',
            'required_documents' => 'nullable|array',
        ]);

        $step->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Langkah workflow berhasil diperbarui.',
            'data' => $step->fresh(),
        ]);
    }

    public function destroyStep(int $definitionId, int $stepId): JsonResponse
    {
        $step = WorkflowStepDefinition::where('workflow_definition_id', $definitionId)
            ->findOrFail($stepId);

        $step->delete();

        return response()->json([
            'success' => true,
            'message' => 'Langkah workflow berhasil dihapus.',
        ]);
    }
}
