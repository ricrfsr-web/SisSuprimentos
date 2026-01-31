<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;

interface ActivityLogRepositoryContract
{
    /**
     * Obtém logs de um modelo específico
     */
    public function getForModel(Model $model, int $limit = null);

    /**
     * Obtém logs de múltiplos modelos
     */
    public function getForModels(array $models);

    /**
     * Cria um log
     */
    public function create(Model $model, string $action, string $description, ?string $userId = null);

    /**
     * Registra mudança de status
     */
    public function logStatusChange(Model $model, string $oldStatus, string $newStatus, string $reason = '');

    /**
     * Obtém logs paginados
     */
    public function paginated(int $perPage = 15);

    /**
     * Busca logs por tipo de ação
     */
    public function byAction(string $action);
}
