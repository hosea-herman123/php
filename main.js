document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll('.comment-form').forEach(form => {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            const postId = this.dataset.postid;
            const commentInput = this.querySelector('.comment-input');
            const commentList = this.closest('.comments-section').querySelector('.comment-list');
            const commentsTitle = this.closest('.comments-section').querySelector('.comments-title');
            const commentStat = this.closest('.post-card').querySelector('.stat i.fa-comment').parentElement;

            let formData = new FormData();
            formData.append("post_id", postId);
            formData.append("comment", commentInput.value);

            try {
                const response = await fetch("../actions/comment.php", {
                    method: "POST",
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    const newComment = document.createElement("div");
                    newComment.className = "comment";
                    newComment.innerHTML = `<strong>${data.username}:</strong> ${data.comment}`;
                    commentList.prepend(newComment);

                    commentInput.value = "";

                    let newCount = parseInt(commentsTitle.textContent.match(/\d+/)[0]) + 1;
                    commentsTitle.textContent = `Comments (${newCount})`;
                    commentStat.innerHTML = `<i class="far fa-comment"></i> ${newCount}`;
                } else {
                    alert("Failed to add comment");
                }
            } catch (err) {
                console.error("Comment error:", err);
            }
        });
    });
});


 document.querySelectorAll('.like-btn').forEach(button => {
    button.addEventListener('click', async function () {
        const icon = this.querySelector('i');
        const countSpan = this.querySelector('span');
        let count = parseInt(countSpan.textContent);
        const postId = this.dataset.postId;

        if (this.classList.contains('liked')) {
            this.classList.remove('liked');
            icon.classList.remove('fas');
            icon.classList.add('far');
            countSpan.textContent = count - 1;
        } else {
            this.classList.add('liked');
            icon.classList.remove('far');
            icon.classList.add('fas');
            countSpan.textContent = count + 1;
        }

        const formData = new FormData();
        formData.append("post_id", postId);

        try {
            const response = await fetch("../actions/like.php", {
                method: "POST",
                body: formData
            });
            const newCount = await response.text();
            countSpan.textContent = newCount; 
        } catch (err) {
            console.error("Like failed:", err);
        }
    });
});