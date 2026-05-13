(function ($) {
  let $taxonomyTable, $taxonomyForm, $taxonomySubmit, $taxonomyName;
  let options = "";

  const pageInit = function () {
    //init variables
    $taxonomyTable = $('#taxonomyTable');
    $taxonomyForm = $('#taxonomy-form');
    $taxonomySubmit = $('#taxonomy-submit');
    $taxonomyName = $('#taxonomy-name');

    //actions
    $taxonomySubmit.on('click', newTaxonomy);
    getPosts();
  };

  const getPosts = function () {
    $.get(TAX_AJAX_URL, {
      action: 'tax_posts'
    }, function (response) {
      if (response.success === true){
        if (response.data.length <= 0) {
          toastr.warning('No Custom Post Types');
        }

        $.each(response.data, function (index, post) {
          options += '<li><input type="checkbox" type="checkbox"/> ' + post.name + '</li>';
        })
      } else {
        toastr.error(response.message);
      }
    });

    getTaxonomies();
  }

  const getTaxonomies = function () {
    $.get(TAX_AJAX_URL, {
      action: 'tax_taxonomy',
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
  }

  const buildTaxonomyTable = function (taxonomies) {
    $taxonomyTable.html("");

    $.each(taxonomies, function (i, taxonomy) {
      $taxonomyTable.append('<tr id="row-' + taxonomy.id + '">' +
        '<td>' + taxonomy.id + '</td>' +
        '<td><input class="tax-edit" type="text" id="taxonomy-' + taxonomy.id + '" name="taxonomy-' + taxonomy.id + '" value="' + taxonomy.name + '"></td>' +
        '<td><div id="list1" class="dropdown-check-list" tabindex="100"><span class="anchor"><ul class="items">' + options + '</ul></span></div></td>' +
        '<td><input class="tax-edit" type="checkbox" id="hier-' + taxonomy.id + '" ' +
        'name="hier-' + taxonomy.id + '" ' + ((taxonomy.hierarhical === 1) ? 'checked':'') + '></td>' +
        '<td><a class="btn btn-danger tax-delete" id="delete-' + taxonomy.id + '">Delete</a></td>' +
        '</tr>');
    });

    setEvents();
  }

  const setEvents = function () {
    $('.tax-edit').off('change');
    $('.tax-delete').off('click');

    $('.tax-edit').on('change', editTaxonomy);
    $('.tax-delete').on('click', editTaxonomy);
  }

  const editTaxonomy = function (e) {
    $.post(TAX_AJAX_URL, {
      action: 'tax_taxonomy',
      data: {
        'taxonomy': e.currentTarget.split('-')[1],
        'item': e.currentTarget.split('-')[0],
        'value': ((e.currentTarget.id.split('-')[0] === 'name') ? e.currentTarget.value :
          ((e.currentTarget.checked) ? 1 : 0))
      }
    })
  }

  const newTaxonomy = function (e) {
    e.preventDefault();

    $.post(TAX_AJAX_URL, {
      action: 'tax_taxonomy',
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
  }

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