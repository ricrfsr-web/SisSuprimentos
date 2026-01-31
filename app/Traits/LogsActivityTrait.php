<?php

namespace App\Traits;

use App\Models\ActivityLog;

/**
 * Trait para centralizar logging de atividades
 * Previne duplicação de código em múltiplos controllers
 */
trait LogsActivityTrait
{
    /**
     * Registra uma atividade para o modelo
     */
    public function logActivity($model, string $action, string $description, ?string $userId = null): ActivityLog
    {
        return ActivityLog::create([
            'loggable_type' => $model::class,
            'loggable_id' => $model->id,
            'action' => $action,
            'description' => $description,
            'user_id' => $userId ?? auth()->id(),
        ]);
    }

    /**
     * Registra mudança de status
     */
    public function logStatusChange($model, string $oldStatus, string $newStatus, string $reason = ''): ActivityLog
    {
        $description = "Status alterado de {$oldStatus} para {$newStatus}";
        if ($reason) {
            $description .= " - {$reason}";
        }

        return $this->logActivity($model, 'status_changed', $description);
    }

    /**
     * Obtém todos os logs de um modelo
     */
    public function getModelLogs($model, int $limit = null)
    {
        $query = ActivityLog::where('loggable_type', $model::class)
            ->where('loggable_id', $model->id)
            ->orderBy('created_at', 'desc');

        if ($limit) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * Obtém logs de múltiplos modelos
     */
    public function getMultipleModelLogs(array $models)
    {
        $logs = [];
        foreach ($models as $model) {
            $logs[$model::class] = $this->getModelLogs($model);
        }
        return $logs;
    }

    /**
     * Obtém logs relacionados (DOD, Suprimento, Compra)
     * Útil para views que mostram histórico completo
     */
    public function getRelatedLogs($dod, $suprimento = null, $compras = null)
    {
        $models = [$dod];
        
        if ($suprimento) {
            $models[] = $suprimento;
        }
        
        if ($compras && is_array($compras)) {
            $models = array_merge($models, $compras);
        }
        
        return $this->getMultipleModelLogs($models);
    }
}
