<?php

namespace App\Traits;

use Hashids\Hashids;
use Illuminate\Database\Eloquent\ModelNotFoundException;

trait HashidTrait
{
    /**
     * Get the value of the model's route key.
     *
     * @return mixed
     */
    public function getRouteKey()
    {
        return $this->encodeId($this->getKey());
    }

    /**
     * Retrieve the model for a bound value.
     *
     * @param  mixed  $value
     * @param  string|null  $field
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function resolveRouteBinding($value, $field = null)
    {
        // Se a busca for por um campo específico (ex: slug), usa o padrão
        if ($field) {
            return parent::resolveRouteBinding($value, $field);
        }

        // Tenta decodificar o ID
        $decoded = $this->decodeId($value);

        if (empty($decoded)) {
            // Se falhar, tenta buscar pelo ID original (retrocompatibilidade)
            // ou lança 404
            if (is_numeric($value)) {
                 return parent::resolveRouteBinding($value, $field);
            }
            throw new ModelNotFoundException();
        }

        return parent::resolveRouteBinding($decoded[0], $field);
    }

    /**
     * Encode the ID.
     */
    public function encodeId($id)
    {
        // Salt único por Model para evitar colisão visual
        $hashids = new Hashids(static::class . config('app.key'), 10);
        return $hashids->encode($id);
    }

    /**
     * Decode the ID.
     */
    public function decodeId($hash)
    {
        $hashids = new Hashids(static::class . config('app.key'), 10);
        return $hashids->decode($hash);
    }
}
