<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;

/**
 * Trait para modelos com workflow de status
 * Centraliza transições e validações de status
 */
trait HasStatusWorkflow
{
    /**
     * Obtém o campo que armazena o status (padrão: 'status')
     */
    public function getStatusField(): string
    {
        return $this->statusField ?? 'status';
    }

    /**
     * Obtém o enum de status do modelo
     * Deve ser sobrescrito na classe que usa o trait
     */
    public function getStatusEnum()
    {
        return null; // Sobrescrever na classe filha
    }

    /**
     * Verifica se a transição é válida
     */
    public function canTransitionTo(string $newStatus): bool
    {
        $currentStatus = $this->getAttribute($this->getStatusField());
        $enum = $this->getStatusEnum();

        if (!$enum || !method_exists($enum, 'validTransitions')) {
            return true; // Se não tiver enum, permite qualquer transição
        }

        $validTransitions = $enum::validTransitions($enum::tryFrom($currentStatus));
        return in_array($newStatus, array_map(fn($e) => $e->value, $validTransitions));
    }

    /**
     * Transiciona para novo status com validação
     */
    public function transitionTo(string $newStatus): bool
    {
        if (!$this->canTransitionTo($newStatus)) {
            throw new \Exception(
                "Transição inválida: {$this->getAttribute($this->getStatusField())} → {$newStatus}"
            );
        }

        return $this->update([$this->getStatusField() => $newStatus]);
    }

    /**
     * Verifica se está em status terminal
     */
    public function isTerminal(): bool
    {
        $statusValue = $this->getAttribute($this->getStatusField());
        $enum = $this->getStatusEnum();

        if (!$enum) {
            return false;
        }

        $status = $enum::tryFrom($statusValue);
        return $status && method_exists($enum, 'isTerminal') && $status->isTerminal();
    }

    /**
     * Obtém o label do status atual
     */
    public function getStatusLabel(): string
    {
        $statusValue = $this->getAttribute($this->getStatusField());
        $enum = $this->getStatusEnum();

        if (!$enum) {
            return $statusValue;
        }

        $status = $enum::tryFrom($statusValue);
        return $status && method_exists($status, 'label') ? $status->label() : $statusValue;
    }

    /**
     * Obtém a cor do status atual
     */
    public function getStatusColor(): string
    {
        $statusValue = $this->getAttribute($this->getStatusField());
        $enum = $this->getStatusEnum();

        if (!$enum) {
            return 'gray';
        }

        $status = $enum::tryFrom($statusValue);
        return $status && method_exists($status, 'color') ? $status->color() : 'gray';
    }
}
