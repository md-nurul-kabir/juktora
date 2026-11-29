<template>
    <Header />

    <nav>
        <router-link to="/">Home</router-link>
        <router-link to="/products">Products</router-link>
    </nav>

    <main>
        <router-view />
    </main>

    <Footer />
</template>
