<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;

class VersioningService
{
    public function update(Model $model, array $data): string
    {
        $oldData = $model->only(array_keys($data));

        if ($oldData == $data) {
            return 'duplicate';
        }

        $version = $model->versions()->max('version') + 1;

        $model->versions()->create([
            'version' => $version,
            'old_data' => $oldData,
            'new_data' => $data,
        ]);

        $model->update($data);

        return 'updated';
    }

    public function create(Model $model): void
    {
        $model->versions()->create([
            'version' => 1,
            'old_data' => null,
            'new_data' => $model->toArray(),
        ]);
    }
}
