(function ($) {
  let $taxonomyTable, $taxonomyForm, $taxonomySubmit, $taxonomyName;
  let options = '';

  const pageInit = function () {
    //init variables
    $taxonomyTable = $('#taxonomyTable');
    $taxonomyForm = $('#taxonomy-form');
    $taxonomySubmit = $('#taxonomy-submit');
    $taxonomyName = $('#taxonomy-name');

    //actions
    $taxonomySubmit.on('click', newTaxonomy);
    getTaxonomies();
  };

  const getTaxonomies = function () {
    $.get(TAX_TAXONOMY_AJAX.url, {
      action: 'tax_taxonomy',
      _wpnonce: TAX_TAXONOMY_AJAX.nonce,
    }, function (response) {
      if (response.success === true) {
        if (response.data.length <= 0) {
          toastr.warning('No Taxonomies Found');
        }
        buildTaxonomyTable(response.data);
      } else {
        toastr.error(response.message);
      }
    });
  };

  const buildTaxonomyTable = function (taxonomies) {
    $taxonomyTable.html('');

    $.each(taxonomies, function (i, taxonomy) {
      //get relationships & build options
      $.get(TAX_TAXONOMY_AJAX.url, {
        action: 'tax_relationships',
        _wpnonce: TAX_TAXONOMY_AJAX.nonce,
        data: {
          'taxonomy_id': taxonomy.id
        }
      }, function (response) {
        if (response.success === true) {
          options = '';
          $.each(response.data, function (i, option) {
            options += '<option value="' + option.id + '" ' + ((parseInt(option.associated) === 1) ? 'selected' : '') + '>' + option.name + '</option>';
          });

          //build table
          $taxonomyTable.append('<tr id="row-' + taxonomy.id + '">' +
            '<td>' + taxonomy.id + '</td>' +
            '<td><input class="tax-edit" type="text" id="name-' + taxonomy.id + '" name="name-' + taxonomy.id + '" value="' + taxonomy.name + '"></td>' +
            '<td><select id="select-' + taxonomy.id + '" class="form-select tax-select" multiple>' + options + '</select></td>' +
            '<td><input class="tax-edit" type="checkbox" id="hierarchical-' + taxonomy.id + '" ' +
            'name="hierarchical-' + taxonomy.id + '" ' + ((parseInt(taxonomy.hierarchical) === 1) ? 'checked' : '') + '></td>' +
            '<td><input class="tax-edit" type="checkbox" id="active-' + taxonomy.id + '" name="active-' + taxonomy.id + '" ' + ((parseInt(taxonomy.active) === 1) ? 'checked' : '') + '></td>' +
            '</tr>');

          setEvents();
        } else {
          toastr.error(response.message);
        }
      });
    });
  };

  const setEvents = function () {
    $('.tax-edit').off('change');
    $('.tax-delete').off('click');
    $('.tax-select').off('change');

    $('.tax-edit').on('change', editTaxonomy);
    $('.tax-delete').on('click', editTaxonomy);
    $('.tax-select').on('change', editPost);
  };

  const editTaxonomy = function (e) {
    $.post(TAX_TAXONOMY_AJAX.url, {
      action: 'tax_taxonomy',
      _wpnonce: TAX_TAXONOMY_AJAX.nonce,
      data: {
        'taxonomy': e.currentTarget.id.split('-')[1],
        'item': e.currentTarget.id.split('-')[0],
        'value': ((e.currentTarget.id.split('-')[0] === 'name') ? e.currentTarget.value :
          ((e.currentTarget.checked) ? 1 : 0))
      }
    }, function (response) {
      if (response.success === true) {
        toastr.success(response.message);
      } else {
        toastr.error(response.message);
      }
    });
  };

  const editPost = function (e) {
    console.log(e);

    let rels = [];
    console.log(e.currentTarget.id.split('-')[1]);

    $.each(e.currentTarget.childNodes, function (key, option) {
      rels.push([e.currentTarget.id.split('-')[1], option.value, ((option.selected === true) ? 1 : 0)]);
    });

    console.log(rels);

    $.post(TAX_TAXONOMY_AJAX.url, {
      action: 'tax_relationships',
      _wpnonce: TAX_TAXONOMY_AJAX.nonce,
      data: {
        'relationships': rels
      }
    }, function (response) {
      if (response.success === true) {
        toastr.success(response.message);
      } else {
        toastr.error(response.message);
      }
    });
  };

  const newTaxonomy = function (e) {
    e.preventDefault();

    $.post(TAX_TAXONOMY_AJAX.url, {
      action: 'tax_taxonomy',
      _wpnonce: TAX_TAXONOMY_AJAX.nonce,
      data: $taxonomyForm.serializeObject(),
    }, function (response) {
      if (response.success === true) {
        $taxonomyName.val('');
        toastr.success(response.message);
        getTaxonomies();
      } else {
        toastr.error(response.message);
      }
    });
  };

  // secret sauce method, thanks Paul Colella
  jQuery.fn.serializeObject = function () {
    let arrayData, objectData;
    arrayData = this.serializeArray();

    objectData = {};

    $.each(arrayData, function () {
      let value;

      if (this.value != null) {
        value = this.value;
      } else {
        value = '';
      }

      if (objectData[this.name] != null) {
        if (!objectData[this.name].push) {
          objectData[this.name] = [objectData[this.name]];
        }

        objectData[this.name].push(value);
      } else {
        objectData[this.name] = value;
      }
    });

    return objectData;
  };

  $(document).ready(function () {
    pageInit();
  });
})(jQuery);