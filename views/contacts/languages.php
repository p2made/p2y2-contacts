<?php
/** Validation-list view; customise this wrapper or the shared row editor. */
echo $this->render('_lookupList', compact('list', 'title', 'fields', 'model', 'revision', 'editing', 'rows', 'choices'));
