<?php

use App\Models\Dod;

$invalidDrafts = Dod::where('status', 'rascunho')
    ->whereNotNull('numero_sequencial')
    ->get(['id', 'status', 'numero_sequencial', 'ano']);

if ($invalidDrafts->count() > 0) {
    echo "Found drafts with sequential numbers:\n";
    foreach ($invalidDrafts as $draft) {
        echo "ID: {$draft->id}, Seq: {$draft->numero_sequencial}/{$draft->ano}\n";
    }
} else {
    echo "No drafts with sequential numbers found.\n";
}

$lastSeq = Dod::whereNotNull('numero_sequencial')->orderBy('numero_sequencial', 'desc')->first();
if ($lastSeq) {
    echo "Last Sequential: {$lastSeq->numero_sequencial}/{$lastSeq->ano} (ID: {$lastSeq->id})\n";
}

$lastId = Dod::orderBy('id', 'desc')->first();
if ($lastId) {
    echo "Last ID: {$lastId->id} (Status: {$lastId->status})\n";
}
