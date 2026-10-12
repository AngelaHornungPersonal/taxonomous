(function ($) {
  let $postsTable, $postsForm, $formSubmit, $postTitle;

  const pageInit = function () {
    //init variables
    $postsTable = $('#postsTable');
    $postsForm = $('#post-form');
    $postTitle = $('#post-name');
    $formSubmit = $('#post-submit');

    //actions
    $formSubmit.on('click', newPost);
    getPosts();
  };

  const getPosts = function () {
    $.get(TAX_POST_AJAX.url, {
      action: 'tax_posts',
      _wpnonce: TAX_POST_AJAX.nonce,
    }, function (response) {
      if (response.success === true) {
        //shoot warning if not
        if (response.data.length <= 0) {
          toastr.warning('No Posts');
        }
        buildPostsTable(response.data);
      } else {
        toastr.error(response.message);
      }
    })
  }

  const buildPostsTable = function (posts) {
    $postsTable.html("");

    $.each(posts, function(index, post){
      $postsTable.append('<tr id="row-' + post.id + '"><form id="edit-post-' + post.id + '">' +
        '<td>' + post.id + '</td>' +
        '<td><input class="post-edit" id="name-' + post.id +'" type="text" value="' + post.name + '"></td>' +
        '<td><input class="post-edit" id="title-' + post.id +'" type="checkbox" ' + ((parseInt(post.title) === 1) ? 'checked' : '') + '></td>' +
        '<td><input class="post-edit" id="editor-' + post.id +'" type="checkbox" ' + ((parseInt(post.editor) === 1) ? 'checked' : '') + '></td>' +
        '<td><input class="post-edit" id="author-' + post.id +'" type="checkbox" ' + ((parseInt(post.author) === 1) ? 'checked' : '') + '></td>' +
        '<td><input class="post-edit" id="thumbnail-' + post.id +'" type="checkbox" ' + ((parseInt(post.thumbnail) === 1) ? 'checked' : '') + '></td>' +
        '<td><input class="post-edit" id="excerpt-' + post.id +'" type="checkbox" ' + ((parseInt(post.excerpt) === 1) ? 'checked' : '') + '></td>' +
        '<td><input class="post-edit" id="pageAttributes-' + post.id +'" type="checkbox" ' + ((parseInt(post.pageAttributes) === 1) ? 'checked' : '') + '></td>' +
        '<td><input class="post-edit" id="active-' + post.id +'" type="checkbox" ' + ((parseInt(post.active) === 1) ? 'checked' : '') + '>' +
        '<?php wp_nonce_field(\'edit-post\' . ' + post.id + '); ?></td>' +
        '</form></tr>');
    });

    setEvents();
  }

  const setEvents = function () {
    //remove prior event listeners
    $('.post-edit').off('change');
    $('.post-delete').off('click');

    //reset events
    $('.post-edit').on('change', editPost);
    $('.post-delete').on('click', editPost);
  }

  const editPost = async function (e) {
    $.post(TAX_POST_AJAX.url, {
      action: 'tax_posts',
      _wpnonce: TAX_POST_AJAX.nonce,
      data: {
        'post': e.currentTarget.id.split('-')[1],
        'item': e.currentTarget.id.split('-')[0],
        'value': ((e.currentTarget.id.split('-')[0] === 'name') ? e.currentTarget.value :
          ((e.currentTarget.checked) ? 1 : 0)),
      }
    }, function (response) {
      if (response.success === true) {
        toastr.success(response.message);
      } else {
        toastr.error(response.message);
      }
    });

    //if one was deleted, reload the entire table
    if (e.currentTarget.id.split('-')[0] === 'delete') {
      $('#row-' + e.currentTarget.id.split('-')[1]).remove();
    }
  }

  const newPost = function (e) {
    e.preventDefault();

    $.post(TAX_POST_AJAX.url, {
      action: 'tax_posts',
      _wpnonce: TAX_POST_AJAX.nonce,
      data: $postsForm.serializeObject(),
    }, function (response) {
      if (response.success === true) {
        $postTitle.val('');
        toastr.success(response.message);
        getPosts();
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