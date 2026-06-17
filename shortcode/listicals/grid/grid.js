(function ($) {
  let $formGroup, $bodyGroup;
  let postTypes, taxTypes;

  const init = function () {
    $formGroup = $('#form-group');
    $bodyGroup = $('#body-group');

    getPostTypes();
    getTaxonomyTypes();
  };

  /** Post Types Management **/
  const getPostTypes = function () {
    $.get(TAX_AJAX_URL, {
      action: 'tax_posts',
      data: {
        'postId': ATTS.split(',')[0]
      }
    }, function (response) {
      console.log(response);
      if (response.success === true) {
        postTypeInit(response.data);
      } else {
        toastr.error(response.message);
      }
    });
  };

  const postTypeInit = function (data) {
    postTypes = data;

    $.each(postTypes, function (i, pType) {
      if (i === 0) {
        $formGroup.append('<select id=\'post-type-select\' ' + ((postTypes.length <= 1) ? 'hidden' : '') + '><option class=\'placeholder\' selected>Select A Post Type</option></select>');
      }

      $('#post-type-select').append('<option value="' + pType.id + '">' + pType.name + '</option>');
    });

    $('#post-type-select').on('change', getPosts);
    //todo if there is only one post type, then how do we force a select change with the post type id?
  };

  /** Taxonomy Types Management **/
  const getTaxonomyTypes = function () {
    $.get(TAX_AJAX_URL, {
      action: 'tax_taxonomy',
      data: {
        'taxId': ATTS.split(',')[1]
      }
    }, function (response) {
      if (response.success === true) {
        taxTypeInit(response.data);
      } else {
        toastr.error(response.message);
      }
    });
  };

  const taxTypeInit = function (data) {
    taxTypes = data;

    $.each(taxTypes, function (i, tType) {
      if (i === 0) {
        $formGroup.append('<select id=\'tax-type-select\' ' + ((taxTypes.length <= 1) ? 'hidden' : '') + '><option selected>Select A Taxonomy Type</option></select>');
      }

      $('#tax-type-select').append('<option value="' + tType.id + '">' + tType.name + '</option>');
    });

    $('#tax-type-select').on('change', getTaxonomies);

    //todo if there is only one taxonomy type, then how do we force a select change with the taxonomy type id?
  };

  const getTaxonomies = function () {
    console.log(taxTypes);
    $.get(TAX_AJAX_URL, {
      action: 'tax_taxonomies',
      data: {}
    }, function (response) {
      if (response.success === true) {
        $.each(response.data, function (i, tax) {
          console.log(tax);
          //append taxonomy drop down if there is one
        });
      }
    });
  };

  /** Post Management **/
  const getPosts = function () {
    $.get(TAX_AJAX_URL, {
      action: 'tax_posts',
      data: {
        postType: $('#post-type-select').val(),
        tax: $('#taxonomy-select').val()
      }
    }, function (response) {
      if (response.success === true) {
        buildPosts(response.data);
      } else {
        toastr.error(response.message);
      }
    });
  };

  const buildPosts = function (posts) {
    $.each(posts, function (i, post) {
      $bodyGroup.append('<div class="col-md3">' +
        '<p>' + post.name + '</p>' +
        '</div>');
    });
  }

  $(document).ready(init);
})(jQuery);