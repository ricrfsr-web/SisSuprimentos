<?php

namespace App\Repositories;

use App\Models\ActivityLog;
use App\Repositories\Contracts\ActivityLogRepositoryContract;
use Illuminate\Database\Eloquent\Model;

class ActivityLogRepository implements ActivityLogRepositoryContract
{
    public function __construct(private ActivityLog $model)
    {
    }

    /**
     * Obtém logs de um modelo específico
     */
    public function getForModel(Model $model, int $limit = null)
    {
        $query = $this->model
            ->where('loggable_type', $model::class)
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
    public function getForModels(array $models)
    {
        $logs = [];
        foreach ($models as $model) {
            $modelClass = $model::class;
            if (!isset($logs[$modelClass])) {
                $logs[$modelClass] = [];
            }
            $logs[$modelClass] = array_merge(
                $logs[$modelClass],
                $this->getForModel($model)->toArray()
            );
        }

        // Ordena todos por data descrescente
        $allLogs = [];
        foreach ($logs as $modelLogs) {
            $allLogs = array_merge($allLogs, $modelLogs);
        }

        usort($allLogs, function ($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });

        return $allLogs;
    }

    /**
     * Cria um log
     */
    public function create(Model $model, string $action, string $description, ?string $userId = null)
    {
        return $this->model->create([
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
    public function logStatusChange(Model $model, string $oldStatus, string $newStatus, string $reason = '')
    {
        $description = "Status alterado de {$oldStatus} para {$newStatus}";
        if ($reason) {
            $description .= " - {$reason}";
        }

        return $this->create($model, 'status_changed', $description);
    }

    /**
     * Obtém logs paginados
     */
    public function paginated(int $perPage = 15)
    {
        return $this->model->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Busca logs por tipo de ação
     */
    public function byAction(string $action)
    {
        return $this->model->where('action', $action)->orderBy('created_at', 'desc')->get();
    }

    /**
     * Obtém logs recentes
     */
    public function recent(int $days = 7, int $limit = 50)
    {
        return $this->model
            ->where('created_at', '>=', now()->subDays($days))
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
