<div class="border border-2 border-dark rounded-end" style="height: 80%; width: 20%;">
    <div class="mt-2">
        <p class="h4 text-center">Tables</p>
        <ul class="mt-4 list-group">
            <a class="list-group-item list-group-item-action list-group-item-info <?=($data['source'] == 'workers')?' active': '' ?>" href="/workers">Workers</a>
            <a class="list-group-item list-group-item-action list-group-item-info <?=($data['source'] == 'people')?' active': '' ?>" href="/people">People</a>
            <a class="list-group-item list-group-item-action list-group-item-info <?=($data['source'] == 'cars')?' active': '' ?>" href="/cars">Cars</a>
            <a class="list-group-item list-group-item-action list-group-item-info <?=($data['source'] == 'executions')?' active': '' ?>" href="/executions">Executions</a>
        </ul>
    </div>
</div>