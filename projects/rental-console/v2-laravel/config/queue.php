<?php
// Synchronous queue is sufficient for a local rental counter application.
return ['default'=>env('QUEUE_CONNECTION','sync'),'connections'=>['sync'=>['driver'=>'sync'],'database'=>['driver'=>'database','table'=>'jobs','queue'=>'default','retry_after'=>90,'after_commit'=>false]],'failed'=>['driver'=>'null','database'=>env('DB_CONNECTION','mysql'),'table'=>'failed_jobs']];
