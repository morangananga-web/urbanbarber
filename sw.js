self.addEventListener("push", function(event) {

    let data = event.data.json();

    self.registration.showNotification(data.title, {
        body: data.body,
        icon: "/urbanbarber/assets/icon.png"
    });

});