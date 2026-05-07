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
    $.get(TAX_AJAX_URL, {
      action: 'tax_posts',
    }, function (response) {
      if (response.success === true) {
        buildPostsTable(response.data);
      } else {
        console.log(response.message);
      }
    })
  }

  const buildPostsTable = function (posts) {
    $.each(posts, function(index, post){
      //todo make none id or text elements checkboxes allowing for updates
      $postsTable.append('<tr>' +
        '<td>' + post.id + '</td>' +
        '<td>' + post.name + '</td>' +
        '<td>' + post.title + '</td>' +
        '<td>' + post.editor + '</td>' +
        '<td>' + post.author + '</td>' +
        '<td>' + post.thumbnail + '</td>' +
        '<td>' + post.excerpt + '</td>' +
        '<td>' + post.pageAttributes + '</td>' +
        '<td><a class="btn btn-danger">Delete</a><a class="btn btn-warning" style="margin-left: 15px;">Copy</a></td>' +
        '</tr>')
    });

    setEvents();
  }

  const setEvents = function (id) {
    //set reactionary events for the table only
  }

  const editPost = function () {
    //more complicated, requires an unregister, then a register plus transferring posts over
  }

  const updatePost = function (e) {

  }

  const deletePost = function (id) {

  }

  const newPost = function (e) {
    e.preventDefault();

    $.post(TAX_AJAX_URL, {
      action: 'tax_posts',
      data: $postsForm.serializeObject(),
    }, function (response) {
      //console.log($postTitle.val());
      if (response.success === true) {
        $postTitle.val('');
      } else {
        console.log(response.message);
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