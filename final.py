class Node:
    def __init__(self,key):
        self.key = key
        self.left = None
        self.right = None

class BST:
    def __init__(self):
        self.root = None

    def insert(self, key):
        self.root = self._insert(self.root,key)

    def _insert(self, node, key):
        if node is None:
            return Node(key)
        if key < node.key:
            node.left = self._insert(node.left,key)
        else:
            node.right = self._insert(node.right,key)

        return node

    def inorder(self):
        self._inorder(self.root)

    def _inorder(self, node):
        if node:
            self._inorder(node.left)
            print(str(node.key) + "->", end=' ')
            self._inorder(node.right)

    
    def preorder(self):
        self._preorder(self.root)

    def _preorder(self, node):
        if node:
            print(str(node.key) + "->", end=' ')
            self._preorder(node.left)
            self._preorder(node.right)

    def postorder(self):
        self._postorder(self.root)
    
    def _postorder(self, node):
        if node:
            self._postorder(node.left)
            self._postorder(node.right)
            print(str(node.key) + "->", end=' ')


bst = BST()
bst.insert(8)
bst.insert(3)
bst.insert(1)
bst.insert(6)
bst.insert(7)
bst.insert(10)
bst.insert(14)
bst.insert(4)

print("Inorder traversal: ", end=' ')
bst.inorder()

print("Preorder traversal: ", end=' ')
bst.preorder()

print("Postorder traversal: ", end=' ')
bst.postorder()